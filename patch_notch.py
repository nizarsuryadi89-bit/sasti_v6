import re

def patch_file(filename):
    with open(filename, "r") as f:
        content = f.read()

    # Wrap the outermost Container in Padding to avoid notch
    old_build = """  @override
  Widget build(BuildContext context) {
    return Container("""
    
    new_build = """  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: EdgeInsets.only(top: MediaQuery.of(context).padding.top),
      child: Container("""

    content = content.replace(old_build, new_build)

    # Make the blue header clip correctly to the top rounded corners
    # The header is inside the column, but its top corners should also be rounded.
    # Currently it has: borderRadius: BorderRadius.vertical(top: Radius.circular(20))
    # It already has it.

    with open(filename, "w") as f:
        f.write(content)

patch_file("mobile_flutter/lib/screens/kokurikuler/widgets/koku_literasi_bottom_sheet.dart")
patch_file("mobile_flutter/lib/screens/kokurikuler/widgets/koku_numerasi_bottom_sheet.dart")
