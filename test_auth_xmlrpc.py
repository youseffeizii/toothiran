import urllib.request, base64

auth = 'Basic ' + base64.b64encode(b'mehrdad:N3IG AyyS B66x RbJT Ybc2 wm8U').decode()
headers = {
    'Authorization': auth,
    'Content-Type': 'text/xml',
    'User-Agent': 'Mozilla/5.0'
}

xml = """<?xml version="1.0"?>
<methodCall>
  <methodName>wp.getOptions</methodName>
  <params>
    <param><value><int>1</int></value></param>
    <param><value><string>mehrdad</string></value></param>
    <param><value><string>N3IG AyyS B66x RbJT Ybc2 wm8U</string></value></param>
    <param>
      <value>
        <array>
          <data>
            <value><string>software_name</string></value>
            <value><string>software_version</string></value>
          </data>
        </array>
      </value>
    </param>
  </params>
</methodCall>"""

req = urllib.request.Request('https://toothiran.com/xmlrpc.php', data=xml.encode(), headers=headers)
with urllib.request.urlopen(req) as resp:
    print("Status:", resp.status)
    print("Body:", resp.read().decode())
