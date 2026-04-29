import sys

file_path = r'c:\Satish\laravel_projects\Degree_College_Project\resources\views\dashboard\add_new_student.blade.php'

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

content = content.replace(
    '<label class="col-sm-4 col-form-label">Guardian (अभिभावक)</label>',
    '<label class="col-sm-4 col-form-label">Local Guardian (स्थानीय अभिभावक)</label>'
)

content = content.replace(
    '<label class="col-sm-4 col-form-label">Guardian No. (संपर्क)</label>',
    '<label class="col-sm-4 col-form-label">Local Contact No. (स्थानीय संपर्क)</label>'
)

content = content.replace(
    '<label class="col-sm-4 col-form-label">Contact No. (संपर्क नंबर)</label>',
    '<label class="col-sm-4 col-form-label">Perm. Contact (स्थायी संपर्क)</label>'
)

content = content.replace(
    '<label class="col-sm-4 col-form-label">Address (पता)</label>',
    '<label class="col-sm-4 col-form-label">Perm. Address (स्थायी पता)</label>'
)

content = content.replace(
    '<label class="col-sm-4 col-form-label">Last School (पिछला स्कूल)</label>',
    '<label class="col-sm-4 col-form-label">Last School/College (पिछला स्कूल/कॉलेज)</label>'
)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print('Replacements done successfully.')
