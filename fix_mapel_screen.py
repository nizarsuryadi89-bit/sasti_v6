with open("mobile_flutter/lib/screens/mapel/mapel_screen.dart", "r") as f:
    content = f.read()

content = content.replace(
    "import 'absensi_mapel_screen.dart';",
    "import 'absensi_mapel_screen.dart';\nimport 'input_nilai_screen.dart';"
)

content = content.replace("jadwal: item,", "jadwal: jadwal,")

with open("mobile_flutter/lib/screens/mapel/mapel_screen.dart", "w") as f:
    f.write(content)
