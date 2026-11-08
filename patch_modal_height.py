import re

def patch_file(filename):
    with open(filename, "r") as f:
        content = f.read()

    # 1. Replace the top Padding wrapper with a maxHeight constraint on the Container
    old_top = """    return Padding(
      padding: EdgeInsets.only(top: MediaQuery.of(context).padding.top),
      child: Container("""
    
    new_top = """    return Container(
      constraints: BoxConstraints(maxHeight: MediaQuery.of(context).size.height * 0.90),"""

    content = content.replace(old_top, new_top)

    # 2. Remove the extra closing parenthesis at the end of the file
    old_bottom = """          ],
        ),
      ),
    ));
  }
}"""

    new_bottom = """          ],
        ),
      ),
    );
  }
}"""
    
    content = content.replace(old_bottom, new_bottom)

    with open(filename, "w") as f:
        f.write(content)

patch_file("mobile_flutter/lib/screens/kokurikuler/widgets/koku_literasi_bottom_sheet.dart")
patch_file("mobile_flutter/lib/screens/kokurikuler/widgets/koku_numerasi_bottom_sheet.dart")
