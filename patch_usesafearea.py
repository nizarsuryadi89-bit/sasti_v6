import re

with open("mobile_flutter/lib/screens/kokurikuler/koku_nilai_screen.dart", "r") as f:
    content = f.read()

content = content.replace("isScrollControlled: true,", "isScrollControlled: true,\n      useSafeArea: true,")

with open("mobile_flutter/lib/screens/kokurikuler/koku_nilai_screen.dart", "w") as f:
    f.write(content)

