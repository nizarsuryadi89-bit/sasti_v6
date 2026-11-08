import re
with open("/Users/a990/.gemini/antigravity-ide/brain/8568a84c-9fc5-475f-9568-a9631c007dd7/task.md", "r") as f:
    content = f.read()
content = content.replace("- [ ] Tambahkan API `get_nilai_mapel`", "- [x] Tambahkan API `get_nilai_mapel`")
content = content.replace("- [ ] Tambahkan API `simpan_nilai_mapel`", "- [x] Tambahkan API `simpan_nilai_mapel`")
with open("/Users/a990/.gemini/antigravity-ide/brain/8568a84c-9fc5-475f-9568-a9631c007dd7/task.md", "w") as f:
    f.write(content)
