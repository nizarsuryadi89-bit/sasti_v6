with open("/Users/a990/.gemini/antigravity-ide/brain/8568a84c-9fc5-475f-9568-a9631c007dd7/task.md", "r") as f:
    content = f.read()

content = content.replace("- [ ] Modify", "- [x] Modify")
content = content.replace("- [ ] Update table cells", "- [x] Update table cells")
content = content.replace("- [ ] Implement color logic", "- [x] Implement color logic")
content = content.replace("- [ ] Create `koku_literasi_bottom_sheet.dart`", "- [x] Create `koku_literasi_bottom_sheet.dart`")
content = content.replace("- [ ] Implement UI for Paragraf", "- [x] Implement UI for Paragraf")
content = content.replace("- [ ] Implement real-time score", "- [x] Implement real-time score")
content = content.replace("- [ ] Implement 'Simpan' button", "- [x] Implement 'Simpan' button")
content = content.replace("- [ ] Create `koku_numerasi_bottom_sheet.dart`", "- [x] Create `koku_numerasi_bottom_sheet.dart`")
content = content.replace("- [ ] Implement UI for Perkalian", "- [x] Implement UI for Perkalian")
content = content.replace("- [ ] Implement real-time Rekap", "- [x] Implement real-time Rekap")

with open("/Users/a990/.gemini/antigravity-ide/brain/8568a84c-9fc5-475f-9568-a9631c007dd7/task.md", "w") as f:
    f.write(content)
