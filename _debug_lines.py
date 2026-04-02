path='c:/xampp/htdocs/point_of_sale/index.php'
with open(path,encoding='utf-8',errors='replace') as f:
    lines=f.readlines()
for i in range(618, 636):
    print(f'{i+1}: {lines[i].rstrip()}')
