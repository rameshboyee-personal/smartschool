import docx
from docx import Document
from docx.shared import Inches, Pt
import io
from PIL import Image, ImageDraw

doc = Document()

# Add Title
p = doc.add_paragraph()
r = p.add_run('Smart School Question Import Template (Word Document)')
r.font.bold = True
r.font.size = Pt(14)

headers = ['question_type', 'level', 'question', 'opt_a', 'opt_b', 'opt_c', 'opt_d', 'opt_e', 'correct']
data_rows = [
    ['singlechoice', 'high', 'What is capital of France?', 'Paris', 'London', 'Berlin', 'Madrid', '', 'opt_a'],
    ['true_false', 'medium', 'The Earth is round.', '', '', '', '', '', 'true'],
    ['singlechoice', 'high', 'Identify the diagram shown below:', 'Sample Image A', 'Sample Image B', 'Sample Image C', 'Sample Image D', '', 'opt_a'],
    ['multichoice', 'high', 'Select primary colors:', 'Red', 'Green', 'Blue', 'Yellow', '', '["opt_a","opt_c"]'],
    ['descriptive', 'high', 'Explain photosynthesis with diagram.', '', '', '', '', '', ''],
    ['singlechoice', 'high', 'x = (-b ± √(b² - 4ac)) / 2a', '3/24', '4/3', '1/2', '4/7', '', 'opt_a']
]

table = doc.add_table(rows=1, cols=9)
table.style = 'Table Grid'

# Header Row
hdr_cells = table.rows[0].cells
for i, header_text in enumerate(headers):
    hdr_cells[i].text = header_text
    hdr_cells[i].paragraphs[0].runs[0].font.bold = True

# Diagram Image
img_io = io.BytesIO()
img = Image.new('RGB', (200, 100), color=(52, 152, 219))
d = ImageDraw.Draw(img)
d.text((30, 40), "SAMPLE DIAGRAM", fill=(255, 255, 255))
img.save(img_io, 'PNG')
img_io.seek(0)

# Add data rows
for row_idx, row_data in enumerate(data_rows):
    row_cells = table.add_row().cells
    for col_idx, cell_value in enumerate(row_data):
        row_cells[col_idx].text = cell_value
        if row_idx == 2 and col_idx == 2:
            p = row_cells[col_idx].paragraphs[0]
            p.add_run('\n')
            p.add_run().add_picture(img_io, width=Inches(1.5))

out_path = r'c:\wamp64\www\smartschool\backend\import\import_question_sample_file.docx'
doc.save(out_path)
print("Saved native docx successfully")
