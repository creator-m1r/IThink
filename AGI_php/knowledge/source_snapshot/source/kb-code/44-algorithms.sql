-- Алгоритмы для Риты: нейтральное тело RCX, подпись и слова имён.
-- Вставка в проект — только для insertable=1 и языков из langs; остальные честно остаются примером.
REPLACE INTO rcx_algo (id,title_ru,intents_ru,intents_en,complexity_ru,signature,body,local_names,langs,insertable,call_example,test_expect,note_ru,lang_note) VALUES
('linear-search','Линейный поиск',
 'линейн поиск перебор search linear',
 'linear search',
 'O(n)',
 '($1:list<i32>, $2:i32) -> i32',
 '$3 = 0
while $3 < $1.len {
 if $1.get($3) == $2 { return $3 }
 $3 += 1
}
return -1',
 'values,target,index','java,ts,js,php',1,'linearSearch(values, target)','-1',
 'Смотрит элементы по порядку; работает на неотсортированном списке.',
 'Целые индексы и сравнение одинаковы во всех целях; отличий округления нет.'),
('binary-search','Двоичный поиск',
 'бинарн двоичн binary поиск дерево bsearch',
 'binary search bsearch tree',
 'O(log n)',
 '($1:list<i32>, $2:i32) -> i32',
 '$3 = 0
$4 = $1.len - 1
while $3 <= $4 {
 $5 = ($3 + $4) >> 1
 if $1.get($5) == $2 { return $5 }
 if $1.get($5) < $2 { $3 = $5 + 1 } else { $4 = $5 - 1 }
}
return -1',
 'values,target,low,high,mid','java,ts,js,php',1,'binarySearch(sorted, 7)','-1',
 'Список должен быть отсортирован. Середина — сдвигом, чтобы не зависеть от дробного деления.',
 'PHP и Java целочисленный сдвиг; в TypeScript число остаётся целым для индекса.'),
('bubble-sort','Пузырьковая сортировка',
 'пузыр bubble сортиров sort',
 'bubble sort',
 'O(n^2)',
 '($1:list<i32>) -> list<i32>',
 '$2 = 0
while $2 < $1.len {
 $3 = 0
 while $3 < $1.len - $2 - 1 {
  if $1.get($3) > $1.get($3 + 1) {
   $4 = $1.get($3)
   $1.set($3, $1.get($3 + 1))
   $1.set($3 + 1, $4)
  }
  $3 += 1
 }
 $2 += 1
}
return $1',
 'values,outer,inner,temp','java,ts,js,php',1,'bubbleSort(values)','1,2,3',
 'Простая сортировка на месте; хороша для небольших списков и как понятный пример.',
 'Меняет переданный список; во всех целях метод set означает замену элемента.'),
('quick-sort','Быстрая сортировка',
 'быстр quick сортиров sort',
 'quick sort quicksort',
 'O(n log n) в среднем',
 '($1:list<i32>) -> list<i32>',
 '$2 = $1.copy()
$3 = $1.copy()
$3.clear()
$3.push(0)
$3.push($2.len - 1)
while $3.len > 0 {
 $4 = $3.len - 1
 $5 = $3.get($4)
 $3.remove($4)
 $4 = $3.len - 1
 $6 = $3.get($4)
 $3.remove($4)
 if $6 < $5 {
  $7 = $2.get($5)
  $8 = $6 - 1
  $9 = $6
  while $9 < $5 {
   if $2.get($9) <= $7 {
    $8 += 1
    $10 = $2.get($8)
    $2.set($8, $2.get($9))
    $2.set($9, $10)
   }
   $9 += 1
  }
  $8 += 1
  $10 = $2.get($8)
  $2.set($8, $2.get($5))
  $2.set($5, $10)
  $3.push($6)
  $3.push($8 - 1)
  $3.push($8 + 1)
  $3.push($5)
 }
}
return $2',
 'values,work,stack,end,index,start,pivot,bound,scan,swap','java,ts,js,php',1,'quickSort(values)','1,2,3',
 'Разбиение вокруг опоры, стек границ вместо рекурсии; исходный список не меняется.',
 'Нужен список для стека: берётся копия входа и очищается — без литералов коллекций.'),
('merge-sort','Сортировка слиянием',
 'слияни merge сортиров sort',
 'merge sort mergesort',
 'O(n log n)',
 '($1:list<i32>) -> list<i32>',
 '$2 = $1.copy()
$3 = $1.copy()
$4 = 1
while $4 < $2.len {
 $5 = 0
 while $5 < $2.len {
  $6 = $5 + $4
  $7 = $6 + $4
  if $7 > $2.len { $7 = $2.len }
  $8 = $5
  $9 = $6
  $10 = $5
  while $8 < $6 && $8 < $2.len && $9 < $7 {
   if $2.get($8) <= $2.get($9) {
    $3.set($10, $2.get($8))
    $8 += 1
   } else {
    $3.set($10, $2.get($9))
    $9 += 1
   }
   $10 += 1
  }
  while $8 < $6 && $8 < $2.len {
   $3.set($10, $2.get($8))
   $8 += 1
   $10 += 1
  }
  while $9 < $7 {
   $3.set($10, $2.get($9))
   $9 += 1
   $10 += 1
  }
  $5 = $7
 }
 $11 = $2
 $2 = $3
 $3 = $11
 $4 *= 2
}
return $2',
 'values,result,temp,width,start,mid,end,left,right,out,swap','java,ts,js,php',1,'mergeSort(values)','1,2,3',
 'Устойчивая сортировка слиянием снизу вверх; два буфера меняются местами на каждом проходе.',
 'Списки создаются копированием входа: литералы коллекций генераторы пока не поддерживают.'),
('hash-table','Хеш-таблица: прибавление значения',
 'хеш hash таблиц словарь счётчик',
 'hash table counter',
 'O(1) в среднем',
 '($1:map<str,i32>, $2:str, $3:i32) -> i32',
 'if !$1.has($2) { $1.set($2, 0) }
$4 = $1.get($2)
$4 += $3
$1.set($2, $4)
return $4',
 'table,key,delta,value','java,ts,js,php',1,'addCount(counts, "a", 2)','2',
 'Показывает чтение, значение по умолчанию и запись в таблицу.',
 'Java Map.get возвращает null, TypeScript — undefined; nil в шифре покрывает оба.'),
('bfs','Обход графа в ширину',
 'граф bfs ширину обход очередь',
 'graph bfs breadth first',
 'O(V+E)',
 '($1:map<str,list<str>>, $2:str) -> list<str>',
 '$3 = [$2]
$4 = []
while $3.len > 0 {
 $5 = $3.get(0)
 $3.remove(0)
 if !$4.has($5) {
  $4.push($5)
  $6 = $1.get($5)
  if $6 != nil {
   for $7 in $6 { $3.push($7) }
  }
 }
}
return $4',
 'graph,start,queue,seen,node,next,child','java,ts,js,php',0,'bfs(graph, "a")','a,b,c',
 'Очередь даёт порядок по расстоянию; посещённые хранятся списком.',
 'Тело использует списковые литералы [] — генераторы их пока не строят, поэтому в проект не вставляется.'),
('dfs','Обход графа в глубину',
 'граф dfs глубину обход рекурси',
 'graph dfs depth first',
 'O(V+E)',
 '($1:map<str,list<str>>, $2:str, $3:list<str>) -> list<str>',
 'if $3.has($2) { return $3 }
$3.push($2)
$4 = $1.get($2)
if $4 != nil {
 for $5 in $4 { @SELF@($1, $5, $3) }
}
return $3',
 'graph,node,seen,next,child','java,ts,js,php',0,'dfs(graph, "a", [])','a,b,c',
 'Спускается по первому соседу и возвращается назад; список посещённых передаётся снаружи.',
 'Нужен пустой список от вызывающего, а литералы [] генераторы пока не строят.'),
('dijkstra','Алгоритм Дейкстры',
 'дейкстр dijkstra кратчайш маршрут вес',
 'dijkstra shortest path',
 'O(V^2) без очереди с приоритетом',
 '($1:map<str,map<str,i32>>, $2:str) -> map<str,i32>',
 '$3 = $1.copy()
$3.clear()
$4 = $1.copy()
$4.clear()
for $5 in $1.keys { $4.set($5, 1000000) }
$4.set($2, 0)
$6 = 0
while $6 < $1.len {
 $7 = ""
 $8 = 1000001
 for $5 in $1.keys {
  $9 = $4.get($5)
  if $9 != nil && $9 < $8 && $3.get($5) == nil {
   $8 = $9
   $7 = $5
  }
 }
 if $8 == 1000001 { break }
 $3.set($7, 0)
 $10 = $1.get($7)
 if $10 != nil {
  for $11 in $10.keys {
   $9 = $10.get($11)
   if $9 != nil {
    $8 = $4.get($7)
    if $8 != nil && $8 + $9 < $4.get($11) { $4.set($11, $8 + $9) }
   }
  }
 }
 $6 += 1
}
return $4',
 'graph,start,seen,dist,round,node,best,edges,weight,target,edge','java,ts,js,php',0,'dijkstra(graph, "a")','a=0,b=1',
 'Взвешенный граф задан таблицей таблиц; бесконечность заменена большим числом.',
 'Нужны таблицы-копии и пустые значения; вставка в проект — после поддержки литералов и опций в генераторах.'),
('knapsack','Динамическое программирование: рюкзак',
 'рюкзак динамическ knapsack dp',
 'knapsack dynamic programming dp',
 'O(2^n) без памяти; с таблицей O(nW)',
 '($1:list<i32>, $2:list<i32>, $3:i32, $4:i32) -> i32',
 'if $4 == 0 || $3 == 0 { return 0 }
if $1.get($4 - 1) > $3 { return @SELF@($1, $2, $3, $4 - 1) }
$5 = @SELF@($1, $2, $3, $4 - 1)
$6 = $2.get($4 - 1) + @SELF@($1, $2, $3 - $1.get($4 - 1), $4 - 1)
return max($5, $6)',
 'weights,values,capacity,count,skip,take','java,ts,js,php',1,'knapsack(weights, values, 10, 3)','0',
 'Рекуррентное соотношение рюкзака; в заметке честно указана цена без таблицы памяти.',
 'Целые веса и стоимости; деления и округления нет, результаты совпадают во всех целях.'),
('lcs','Наибольшая общая подпоследовательность',
 'подпоследовательн lcs общ динамическ',
 'longest common subsequence lcs',
 'O(2^(m+n)) без памяти; с таблицей O(mn)',
 '($1:str, $2:str, $3:i32, $4:i32) -> i32',
 'if $3 == 0 || $4 == 0 { return 0 }
if $1.slice($3 - 1, $3).has($2.slice($4 - 1, $4)) { return 1 + @SELF@($1, $2, $3 - 1, $4 - 1) }
$5 = @SELF@($1, $2, $3 - 1, $4)
$6 = @SELF@($1, $2, $3, $4 - 1)
return max($5, $6)',
 'first,second,length first,length second,skip first,skip second','java,ts,js,php',1,'lcs("abc", "ac", 3, 2)','2',
 'Рекуррентная формула LCS; длины передаются, чтобы не считать их повторно.',
 'Срез строки slice имеет одинаковый смысл [start, end) во всех целях.'),
('backtracking','Перебор с возвратом',
 'перебор backtrack откат подмнож рюкзак',
 'backtracking backtrack subset',
 'O(2^n)',
 '($1:list<i32>, $2:i32, $3:i32) -> i32',
 'if $2 == $1.len {
 if $3 == 0 { return 1 }
 return 0
}
return @SELF@($1, $2 + 1, $3) + @SELF@($1, $2 + 1, $3 - $1.get($2))',
 'values,index,sum','java,ts,js,php',1,'countSubsets(values, 0, 0)','1',
 'Ветвление «взять или пропустить»: число подмножеств с заданной суммой.',
 'Рекурсия одинакова во всех целях; глубина равна длине списка.'),
('string-search','Поиск подстроки',
 'строк подстрок поиск string search',
 'string substring search',
 'O(n) по встроенной операции',
 '($1:str, $2:str) -> i32',
 'if $1.has($2) { return $1.index($2) }
return -1',
 'text,needle','java,ts,js,php',1,'findText("hello", "ll")','2',
 'Показывает встроенные операции строки: наличие и номер вхождения.',
 'index возвращает номер или -1; шаблоны отмечены в rcx_member_map.'),
('pagination','Постраничный вывод',
 'пагинац страниц page листан',
 'pagination page paging',
 'O(1)',
 '($1:i32, $2:i32, $3:i32) -> i32',
 'if $2 < 1 { return 0 }
if $3 < 1 { return 0 }
return ($2 - 1) * $3 + 1',
 'total,page,size','java,ts,js,php',1,'pageOffset(100, 3, 10)','21',
 'Смещение первой записи страницы; total оставлен для проверки границ вызывающим.',
 'Отличие только у номера страницы: он с единицы, как принято в интерфейсе.'),
('validation','Проверка входных данных',
 'валидац проверк validation validate ограничен',
 'validation validate check',
 'O(1)',
 '($1:str, $2:i32) -> bool',
 'if $1.len == 0 { return false }
if $2 < 0 { return false }
return $2 <= 1000000',
 'name,count','java,ts,js,php',1,'isValid("a", 10)','true',
 'Пустое имя и отрицательное количество отклоняются; верхняя граница защищает от переполнения.',
 'Границы одинаковы во всех целях; строки сравниваются по длине, а не по байтам.');
