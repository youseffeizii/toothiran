import urllib.request, xml.etree.ElementTree as ET

xml = """<?xml version="1.0"?>
<methodCall>
  <methodName>system.listMethods</methodName>
  <params></params>
</methodCall>"""

req = urllib.request.Request('https://toothiran.com/xmlrpc.php', data=xml.encode(), headers={'Content-Type': 'text/xml', 'User-Agent': 'Mozilla/5.0'})
with urllib.request.urlopen(req) as resp:
    tree = ET.fromstring(resp.read().decode())
    methods = [elem.text for elem in tree.iter('string') if elem.text and elem.text.startswith('wp.')]
    print("WP Methods:", methods)
