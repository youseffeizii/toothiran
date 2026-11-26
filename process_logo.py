from PIL import Image
import numpy as np

img = Image.open('/home/yousef/.gemini/antigravity/brain/4db0217a-a659-4046-8f05-93acc5f31766/.user_uploaded/media_1791061107699.jpg').convert('RGBA')
arr = np.array(img, dtype=np.float32)

# Calculate closeness to white
# White is (255, 255, 255)
# Check brightness / RGB values
r, g, b, a = arr[:,:,0], arr[:,:,1], arr[:,:,2], arr[:,:,3]
# Distance from white
dist = np.sqrt((255 - r)**2 + (255 - g)**2 + (255 - b)**2)

# Smooth alpha transition
# Pixels with dist < 15 are 0 alpha (fully transparent)
# Pixels with dist > 40 are 255 alpha (fully opaque)
# Between 15 and 40, linearly interpolate
alpha = np.clip((dist - 15) / (40 - 15) * 255, 0, 255)

arr[:,:,3] = alpha
result = Image.fromarray(arr.astype(np.uint8))

# Crop to non-transparent bounding box
bbox = result.getbbox()
if bbox:
    # Add a small padding (10px)
    pad = 10
    left = max(0, bbox[0] - pad)
    top = max(0, bbox[1] - pad)
    right = min(result.width, bbox[2] + pad)
    bottom = min(result.height, bbox[3] + pad)
    result = result.crop((left, top, right, bottom))

result.save('toothiran_logo_transparent.png', 'PNG')
print("Processed logo saved. Dimensions:", result.size)
