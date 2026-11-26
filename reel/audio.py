"""Synthesizes the reel's music bed + sound effects (pure numpy, no samples, no copyright issues).
Reads events.json (written by render.js from scene.html, so every sound is locked to its animation)."""
import json, numpy as np, wave, sys

SR = 44100
DUR = 38.4
N = int(SR * DUR)
rng = np.random.default_rng(11)
events = json.load(open('events.json'))

BPM = 110.0
BEAT = 60.0 / BPM
T0 = 3.0          # the "drop" (phone enters)
T_END = 35.7      # CTA: everything resolves

def tt(d):
    return np.arange(int(d * SR)) / SR

def lp(x, fc):
    """one-pole low-pass (vectorised with cumulative trick via FFT smoothing)"""
    a = np.exp(-2 * np.pi * fc / SR)
    n = len(x)
    # exponential smoothing via FFT convolution with decaying kernel
    k = a ** np.arange(min(n, 4096))
    k = k / k.sum()
    return np.convolve(x, k)[:n]

def hp(x, fc):
    return x - lp(x, fc)

def sweep(d, f0, f1, bw=0.45):
    n = int(d * SR)
    noise = rng.standard_normal(n + 2048)
    out = np.zeros(n + 2048)
    win = np.hanning(1024)
    hop = 256
    freqs = np.fft.rfftfreq(1024, 1 / SR)
    lf = np.log2(freqs + 1)
    for i in range(0, n, hop):
        f = f0 * (f1 / f0) ** (i / max(1, n))
        S = np.fft.rfft(noise[i:i + 1024] * win)
        g = np.exp(-0.5 * ((lf - np.log2(f)) / bw) ** 2)
        out[i:i + 1024] += np.fft.irfft(S * g)
    out = out[:n]
    return out / (np.max(np.abs(out)) + 1e-9)

def adsr(n, a=0.005, decay=0.2, power=1.0):
    t = np.arange(n) / SR
    e = np.exp(-t / decay) ** power
    att = np.minimum(1, t / max(a, 1e-4))
    return e * att

def saw(f, t, harm=10):
    y = np.zeros_like(t)
    for h in range(1, harm + 1):
        if f * h > 9000:
            break
        y += np.sin(2 * np.pi * f * h * t) / h * (1 if h % 2 else 0.8)
    return y * 0.6

# ------------------------------------------------------------------ sound effects
def fx_whoosh(d=0.7, g=1.0):
    s = sweep(d, 300, 5200, 0.55)
    x = np.linspace(0, 1, len(s))
    return s * np.sin(np.pi * x) ** 1.4 * 0.7

def fx_swipe(d=1.0, g=1.0):
    s = sweep(d, 500, 2200, 0.7)
    x = np.linspace(0, 1, len(s))
    return s * np.sin(np.pi * x) ** 2 * 0.45

def fx_pop(p=1.0):
    t = tt(0.16)
    f = (520 * p) * (1 + 1.2 * np.exp(-t / 0.018))
    ph = 2 * np.pi * np.cumsum(f) / SR
    return (np.sin(ph) * adsr(len(t), 0.001, 0.045) * 0.8 + hp(rng.standard_normal(len(t)), 3000) * adsr(len(t), 0.0005, 0.004) * 0.15)

def fx_click(p=1.0):
    t = tt(0.07)
    return hp(rng.standard_normal(len(t)), 1800) * adsr(len(t), 0.0004, 0.008) * 0.6 + np.sin(2 * np.pi * 1500 * p * t) * adsr(len(t), 0.0004, 0.014) * 0.5

def fx_key(p=1.0):
    t = tt(0.05)
    return hp(rng.standard_normal(len(t)), 2500) * adsr(len(t), 0.0003, 0.006) * 0.55 + np.sin(2 * np.pi * 2300 * p * t) * adsr(len(t), 0.0003, 0.008) * 0.25

def fx_tick(p=1.0):
    t = tt(0.04)
    return np.sin(2 * np.pi * 1700 * p * t) * adsr(len(t), 0.0004, 0.007) * 0.6

def fx_ding(p=1.0):
    t = tt(1.4)
    y = np.zeros_like(t)
    for m, a, dcy in [(1, 1.0, 0.55), (2.0, 0.45, 0.38), (2.76, 0.25, 0.25), (4.1, 0.12, 0.15)]:
        y += np.sin(2 * np.pi * 988 * p * m * t) * np.exp(-t / dcy) * a
    return y * 0.55 * np.minimum(1, t / 0.002)

def fx_ping(p=1.0):
    t = tt(1.6)
    return np.sin(2 * np.pi * 2093 * p * t) * np.exp(-t / 0.5) * 0.35 * np.minimum(1, t / 0.002)

def fx_sparkle(g=1.0):
    d = 0.9
    out = np.zeros(int(d * SR))
    notes = [1568, 2093, 2637, 3136, 3951, 4699]
    for i, f in enumerate(notes):
        s = int(i * 0.07 * SR)
        t = tt(0.5)
        y = np.sin(2 * np.pi * f * t) * np.exp(-t / 0.14) * np.minimum(1, t / 0.002) * 0.45
        out[s:s + len(y)] += y[:len(out) - s]
    return out

def fx_boom(g=1.0):
    t = tt(1.6)
    f = 38 + 90 * np.exp(-t / 0.09)
    ph = 2 * np.pi * np.cumsum(f) / SR
    y = np.sin(ph) * np.exp(-t / 0.55) * 1.0
    n = lp(rng.standard_normal(len(t)), 900) * np.exp(-t / 0.12) * 1.4
    return np.tanh((y + n) * 1.3) * 0.9

def fx_impact(g=1.0):
    t = tt(1.4)
    f = 52 + 110 * np.exp(-t / 0.06)
    ph = 2 * np.pi * np.cumsum(f) / SR
    y = np.sin(ph) * np.exp(-t / 0.35)
    c = hp(rng.standard_normal(len(t)), 5000) * np.exp(-t / 0.35) * 0.5
    return np.tanh((y + c) * 1.2) * 0.85

def fx_riser(d=2.8, g=1.0):
    n = int(d * SR)
    s = sweep(d, 250, 7500, 0.6)
    x = np.linspace(0, 1, n)
    t = x * d
    tone = np.sin(2 * np.pi * np.cumsum(180 * (1 + 8 * x ** 2)) / SR) * 0.25
    return (s * 0.8 + tone) * x ** 2.2

FX = {
    'whoosh': lambda e: fx_whoosh(0.75), 'swipe': lambda e: fx_swipe(e.get('d', 0.9)), 'pop': lambda e: fx_pop(e.get('p', 1.0)),
    'click': lambda e: fx_click(e.get('p', 1.0)), 'key': lambda e: fx_key(e.get('p', 1.0)), 'tick': lambda e: fx_tick(e.get('p', 1.0)),
    'ding': lambda e: fx_ding(e.get('p', 1.0)), 'ping': lambda e: fx_ping(e.get('p', 1.0)), 'sparkle': lambda e: fx_sparkle(),
    'boom': lambda e: fx_boom(), 'impact': lambda e: fx_impact(), 'riser': lambda e: fx_riser(e.get('d', 2.8)),
}

def place(buf, sig, t, gain=1.0, pan=0.0):
    i = int(t * SR)
    if i >= buf.shape[1]:
        return
    sig = sig[:buf.shape[1] - i]
    l = gain * np.cos((pan + 1) * np.pi / 4)
    r = gain * np.sin((pan + 1) * np.pi / 4)
    buf[0, i:i + len(sig)] += sig * l
    buf[1, i:i + len(sig)] += sig * r

def reverb(buf, wet=0.25, d=1.8):
    t = tt(d)
    ir = rng.standard_normal((2, len(t))) * np.exp(-t / 0.45)
    ir[:, :int(0.012 * SR)] = 0
    size = 1 << int(np.ceil(np.log2(buf.shape[1] + len(t))))
    out = np.zeros_like(buf)
    for c in range(2):
        out[c] = np.fft.irfft(np.fft.rfft(buf[c], size) * np.fft.rfft(ir[c], size), size)[:buf.shape[1]]
    out /= (np.max(np.abs(out)) + 1e-9)
    return buf + out * wet * np.max(np.abs(buf))

# ------------------------------------------------------------------ music
def kick():
    t = tt(0.45)
    f = 48 + 120 * np.exp(-t / 0.035)
    ph = 2 * np.pi * np.cumsum(f) / SR
    return np.tanh(np.sin(ph) * np.exp(-t / 0.16) * 1.6) * 0.9

def clap():
    t = tt(0.3)
    n = hp(rng.standard_normal(len(t)), 900)
    n = lp(n, 7000)
    e = np.zeros(len(t))
    for off in (0, 0.011, 0.022):
        s = int(off * SR)
        e[s:] += np.exp(-(t[:len(t) - s]) / 0.012) * 0.6
    e += np.exp(-t / 0.09) * 0.55
    return n * e * 0.5

def hat(open_=False):
    d = 0.22 if open_ else 0.06
    t = tt(d)
    return hp(rng.standard_normal(len(t)), 7000) * np.exp(-t / (0.09 if open_ else 0.017)) * 0.25

def note_f(name):
    semis = {'C': 0, 'D': 2, 'E': 4, 'F': 5, 'G': 7, 'A': 9, 'B': 11}
    n, o = name[0], int(name[-1])
    s = semis[n] + (1 if '#' in name else 0)
    return 440.0 * 2 ** ((s - 9) / 12 + (o - 4))

PROG = [  # (root bass, chord tones for pad/arp)
    ('A1', ['A3', 'C4', 'E4', 'A4']),
    ('F1', ['F3', 'A3', 'C4', 'F4']),
    ('C2', ['E3', 'G3', 'C4', 'E4']),
    ('G1', ['D3', 'G3', 'B3', 'D4']),
]

music = np.zeros((2, N))
bar_len = 4 * BEAT

# pad (whole piece, swells in during the intro)
t_all = np.arange(N) / SR
pad = np.zeros(N)
t = T0 - 3.0
bar = 0
tstart = 0.0
while tstart < T_END + 2.5:
    if tstart < T0:
        # intro: a single long Am swell from 0 to the drop
        chord = PROG[0][1]; seg = T0 - tstart; nxt = T0
    else:
        chord = PROG[bar % 4][1]; seg = bar_len; nxt = tstart + bar_len
    n = int(seg * SR); i0 = int(tstart * SR)
    if i0 >= N:
        break
    n = min(n, N - i0)
    tt_ = np.arange(n) / SR
    y = np.zeros(n)
    for k, nm in enumerate(chord):
        f = note_f(nm)
        for det in (-0.004, 0.0, 0.004):
            y += saw(f * (1 + det), tt_ + k * 0.01, 7) * 0.12
    y = lp(y, 1400 if tstart >= T0 else 700)
    att = np.minimum(1, tt_ / (2.5 if tstart < T0 else 0.25)) * np.minimum(1, (seg - tt_) / 0.18 + 0.0001)
    pad[i0:i0 + n] += y * att
    if tstart >= T0:
        bar += 1
    tstart = nxt
# fade the pad at the very end
pad *= np.clip((DUR - 0.2 - t_all) / 1.4, 0, 1)
music[0] += pad * 0.7; music[1] += np.roll(pad, int(0.012 * SR)) * 0.7

# drums + bass + arp
kick_times = []
beat_i = 0
t = T0
while t < T_END - 0.05:
    kick_times.append(t)
    place(music, kick(), t, 0.95)
    if beat_i % 2 == 1:
        place(music, clap(), t, 0.7, 0.05)
    # hats: offbeat 8ths, 16ths during the speed section
    place(music, hat(True if beat_i % 4 == 3 else False), t + BEAT / 2, 0.55, -0.2)
    if 26.3 <= t <= 31.8 or beat_i % 8 == 7:
        place(music, hat(), t + BEAT / 4, 0.3, 0.2); place(music, hat(), t + 3 * BEAT / 4, 0.3, -0.2)
    if beat_i % 4 == 0 and beat_i > 0:
        pass
    beat_i += 1
    t += BEAT

# bass (sine + a little saw) — 8th-note pattern on the chord root, octave bumps
t = T0; bar = 0
while t < T_END - 0.05:
    root = note_f(PROG[bar % 4][0])
    for step in range(8):
        tn = t + step * BEAT / 2
        if tn >= T_END:
            break
        f = root * (2 if step in (3, 6) else 1)
        tl = tt(BEAT / 2 * 0.9)
        y = (np.sin(2 * np.pi * f * tl) + 0.35 * np.sin(2 * np.pi * 2 * f * tl)) * adsr(len(tl), 0.004, 0.22)
        place(music, y * 0.55, tn, 0.9)
    t += bar_len; bar += 1

# plucky arp from the 3rd bar on
t = T0 + 2 * bar_len; bar = 2
while t < T_END - 0.05:
    chord = [note_f(n) * 2 for n in PROG[bar % 4][1]]
    order = [0, 1, 2, 3, 2, 1, 2, 3]
    for step in range(8):
        tn = t + step * BEAT / 2
        if tn >= T_END:
            break
        f = chord[order[step]]
        tl = tt(0.35)
        y = (np.sin(2 * np.pi * f * tl) * 0.7 + np.sin(2 * np.pi * 2 * f * tl) * 0.25) * adsr(len(tl), 0.002, 0.11)
        place(music, y * 0.22, tn, 1.0, -0.5 + 0.12 * step)
    t += bar_len; bar += 1

# side-chain pump on everything except kick/clap/hats (approximated: duck the pad+bass+arp bus by multiplying whole music, kick restored by add-back)
duck = np.ones(N)
for kt in kick_times:
    i = int(kt * SR); L = int(0.38 * SR)
    x = np.arange(min(L, N - i)) / SR
    duck[i:i + len(x)] *= (1 - 0.5 * np.exp(-x / 0.11))
music *= duck

# final hit on the CTA: crash + pad swell then decay
place(music, fx_impact(), T_END, 0.9)
crash = hp(rng.standard_normal(int(2.4 * SR)), 4000) * np.exp(-tt(2.4) / 0.7) * 0.5
place(music, crash, T_END, 0.7)
music = reverb(music, 0.18)
music *= np.clip((DUR - 0.05 - t_all) / 1.2, 0, 1)   # outro fade
mpk = np.max(np.abs(music)); music /= mpk

# ------------------------------------------------------------------ sfx bus
sfx = np.zeros((2, N))
for idx, e in enumerate(events):
    k = e['k']; sig = FX[k](e)
    sig = sig / (np.max(np.abs(sig)) + 1e-9)
    pan = np.sin(idx * 2.399) * (0.35 if k in ('key', 'tick', 'pop', 'click') else 0.15)
    place(sfx, sig, e['t'], 0.55 * e['g'], pan)
sfx = reverb(sfx, 0.12, 1.2)
sfx /= (np.max(np.abs(sfx)) + 1e-9)

mix = music * 0.50 + sfx * 0.80
mix = np.tanh(mix * 1.15) / np.tanh(1.15)
mix *= 0.89 / (np.max(np.abs(mix)) + 1e-9)

pcm = (np.clip(mix, -1, 1) * 32767).astype('<i2')
with wave.open('reel_audio.wav', 'wb') as w:
    w.setnchannels(2); w.setsampwidth(2); w.setframerate(SR)
    w.writeframes(np.stack([pcm[0], pcm[1]], axis=1).tobytes())
print('wrote reel_audio.wav', DUR, 's,', len(events), 'sfx events, peak', float(np.max(np.abs(mix))))
