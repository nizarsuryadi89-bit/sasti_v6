import re

with open("mobile_flutter/lib/core/api_service.dart", "r") as f:
    content = f.read()

new_method = """  Future<dynamic> simpanJurnalPpp(Map<String, dynamic> data) =>
      _request('/api/mobile/simpan_jurnal_ppp', method: 'POST', body: data, returnFullResponse: true);
      
  Future<dynamic> getMonitoringPpp(String tanggal) =>
      _request('/api/mobile/monitoring_ppp?tanggal=$tanggal', returnFullResponse: true);"""

content = content.replace("  Future<dynamic> simpanJurnalPpp(Map<String, dynamic> data) =>\n      _request('/api/mobile/simpan_jurnal_ppp', method: 'POST', body: data, returnFullResponse: true);", new_method)

with open("mobile_flutter/lib/core/api_service.dart", "w") as f:
    f.write(content)

