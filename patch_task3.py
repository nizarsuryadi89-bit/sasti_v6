import re
with open("/Users/a990/.gemini/antigravity-ide/brain/8568a84c-9fc5-475f-9568-a9631c007dd7/task.md", "r") as f:
    content = f.read()
content = content.replace("- [ ] Add `getMonitoringPpp`", "- [x] Add `getMonitoringPpp`")
content = content.replace("- [ ] Create `mobile_flutter/lib/screens/ppp/monitoring_ppp_screen.dart`", "- [x] Create `mobile_flutter/lib/screens/ppp/monitoring_ppp_screen.dart`")
content = content.replace("- [ ] Add \"Monitoring PPP\" button in `mobile_flutter/lib/screens/ppp/ppp_screen.dart`", "- [x] Add \"Monitoring PPP\" button in `mobile_flutter/lib/screens/ppp/ppp_screen.dart`")
with open("/Users/a990/.gemini/antigravity-ide/brain/8568a84c-9fc5-475f-9568-a9631c007dd7/task.md", "w") as f:
    f.write(content)
