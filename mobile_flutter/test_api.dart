import 'dart:convert';
import 'package:http/http.dart' as http;

void main() async {
  final response = await http.get(Uri.parse('http://localhost/sasti_v5/api/mobile/get_master_input'));
  print(response.body.substring(0, 100));
}
