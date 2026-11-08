import re
with open("/Users/a990/.gemini/antigravity-ide/brain/8568a84c-9fc5-475f-9568-a9631c007dd7/task.md", "r") as f:
    content = f.read()
content = content.replace("- [ ] Tambahkan `getNilaiMapel`", "- [x] Tambahkan `getNilaiMapel`")
content = content.replace("- [ ] Tambahkan tombol \"Isi Nilai\"", "- [x] Tambahkan tombol \"Isi Nilai\"")
content = content.replace("- [ ] Buat layar `input_nilai_screen.dart`", "- [x] Buat layar `input_nilai_screen.dart`")
content = content.replace("- [ ] Implementasikan *logic* penyimpanan massal", "- [x] Implementasikan *logic* penyimpanan massal")
with open("/Users/a990/.gemini/antigravity-ide/brain/8568a84c-9fc5-475f-9568-a9631c007dd7/task.md", "w") as f:
    f.write(content)
