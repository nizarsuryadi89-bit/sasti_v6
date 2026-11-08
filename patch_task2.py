import re
with open("/Users/a990/.gemini/antigravity-ide/brain/8568a84c-9fc5-475f-9568-a9631c007dd7/task.md", "r") as f:
    content = f.read()
content = content.replace("- [ ] Add `monitoring_ppp` endpoint", "- [x] Add `monitoring_ppp` endpoint")
with open("/Users/a990/.gemini/antigravity-ide/brain/8568a84c-9fc5-475f-9568-a9631c007dd7/task.md", "w") as f:
    f.write(content)
