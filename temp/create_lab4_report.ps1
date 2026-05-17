$ErrorActionPreference = 'Stop'

$root = Resolve-Path (Join-Path $PSScriptRoot '..')
$docsDir = Join-Path $root 'docs'
$originalDoc = Get-ChildItem -LiteralPath $docsDir -Filter '*.doc' |
    Where-Object { $_.Name -like '*Герасимчук*' -and $_.Name -notlike '~$*' -and $_.Name -ne 'my_report_source.doc' } |
    Select-Object -First 1

if (-not $originalDoc) {
    throw 'Original .doc file for Herasymchuk was not found in docs.'
}

$sourceCopyPath = Join-Path $root 'temp\working_lab4_report.doc'
Copy-Item -LiteralPath $originalDoc.FullName -Destination $sourceCopyPath -Force
$sourceDoc = Get-Item -LiteralPath $sourceCopyPath

if (-not $sourceDoc) {
    throw 'Source .doc file for Herasymchuk was not found in docs.'
}

$targetDoc = Join-Path $docsDir 'ЗВІТ4_герасимчук_вт-24-1_готовий.doc'
$logPath = Join-Path $root 'temp\create_lab4_report.log'
Set-Content -LiteralPath $logPath -Value 'start' -Encoding UTF8

function Write-Log {
    param([string]$Message)
    Add-Content -LiteralPath $logPath -Value ((Get-Date -Format 'HH:mm:ss') + ' ' + $Message) -Encoding UTF8
}

function Get-CodeText {
    param([string]$RelativePath)

    $path = Join-Path $root $RelativePath
    if (-not (Test-Path -LiteralPath $path)) {
        throw "Code file not found: $RelativePath"
    }

    return (Get-Content -LiteralPath $path -Raw -Encoding UTF8).TrimEnd()
}

function Add-Paragraph {
    param(
        [object]$Document,
        [string]$Text = '',
        [int]$Size = 14,
        [bool]$Bold = $false,
        [int]$Alignment = 0,
        [string]$FontName = 'Times New Roman'
    )

    $paragraph = $Document.Paragraphs.Add()
    $paragraph.Range.Text = $Text
    $paragraph.Range.Font.Name = $FontName
    $paragraph.Range.Font.Size = $Size
    $paragraph.Range.Font.Bold = [int]$Bold
    $paragraph.Range.Font.Color = 0
    $paragraph.Alignment = $Alignment
    $paragraph.Range.InsertParagraphAfter() | Out-Null
}

function Add-CodeBlock {
    param(
        [object]$Document,
        [string]$FileName,
        [string]$Code
    )

    Add-Paragraph -Document $Document -Text ($FileName + ':') -Size 14 -Bold $false

    $range = $Document.Range()
    $range.Start = $Document.Content.End - 1
    $range.End = $Document.Content.End - 1

    $table = $Document.Tables.Add($range, 1, 1)
    $table.Borders.Enable = 0
    $table.TopPadding = 6
    $table.BottomPadding = 6
    $table.LeftPadding = 8
    $table.RightPadding = 8

    $cellRange = $table.Cell(1, 1).Range
    $cellRange.Text = $Code
    $cellRange.Font.Name = 'Consolas'
    $cellRange.Font.Size = 9
    $cellRange.Font.Color = 16777215
    $cellRange.Shading.BackgroundPatternColor = 2039583

    $after = $Document.Range()
    $after.Start = $Document.Content.End - 1
    $after.End = $Document.Content.End - 1
    $after.InsertParagraphAfter() | Out-Null
}

function Add-ResultPlace {
    param(
        [object]$Document,
        [int]$Number
    )

    Add-Paragraph -Document $Document -Text 'Результат виконання програми:' -Size 14 -Bold $true
    for ($i = 0; $i -lt 8; $i++) {
        Add-Paragraph -Document $Document -Text '' -Size 14
    }
    Add-Paragraph -Document $Document -Text ("Рис. $Number. Результат виконання програми") -Size 14 -Alignment 1
}

function Get-HeaderFooterText {
    param([object]$Document)

    $items = New-Object System.Collections.Generic.List[string]
    foreach ($section in $Document.Sections) {
        foreach ($header in $section.Headers) {
            $items.Add($header.Range.Text)
        }
        foreach ($footer in $section.Footers) {
            $items.Add($footer.Range.Text)
        }
    }
    return ($items -join "`n---`n")
}

$word = New-Object -ComObject Word.Application
$word.Visible = $false
$word.DisplayAlerts = 0

try {
    $doc = $word.Documents.Open($sourceDoc.FullName)
    Write-Log 'opened source document'
    $headerFooterBefore = Get-HeaderFooterText -Document $doc
    Write-Log 'read header/footer before'

    $endRange = $doc.Range()
    $endRange.Start = $doc.Content.End - 1
    $endRange.End = $doc.Content.End - 1
    $endRange.InsertBreak(7) | Out-Null

    Add-Paragraph -Document $doc -Text 'Лабораторна робота №4' -Size 16 -Bold $true -Alignment 1
    Add-Paragraph -Document $doc -Text 'Тема: Об''єктно-орієнтоване програмування в PHP.' -Size 14
    Add-Paragraph -Document $doc -Text 'Мета роботи: навчитися використовувати класи, об''єкти, простори імен, автозавантаження, наслідування, абстрактні класи, інтерфейси та статичні методи в PHP.' -Size 14
    Add-Paragraph -Document $doc -Text 'Студент: Герасимчук Владислав Юрійович. Група: ВТ-24-1. Підгрупа: 1. Варіант: 7.' -Size 14
    Add-Paragraph -Document $doc -Text 'Хід роботи' -Size 16 -Bold $true
    Write-Log 'added intro'

    Add-Paragraph -Document $doc -Text 'Завдання 1. Організація класів по каталогах у проєкті' -Size 14 -Bold $true
    Add-Paragraph -Document $doc -Text 'У проєкті створено каталоги Models, Controllers і Views. У кожному каталозі розміщено окремий клас для моделі, контролера та представлення користувача.' -Size 14
    Add-Paragraph -Document $doc -Text 'Лістинг програми:' -Size 14 -Bold $true
    Add-CodeBlock -Document $doc -FileName 'UserModel.php' -Code (Get-CodeText 'task1_4\Models\UserModel.php')
    Add-CodeBlock -Document $doc -FileName 'UserController.php' -Code (Get-CodeText 'task1_4\Controllers\UserController.php')
    Add-CodeBlock -Document $doc -FileName 'UserView.php' -Code (Get-CodeText 'task1_4\Views\UserView.php')
    Add-ResultPlace -Document $doc -Number 1
    Write-Log 'added task 1'

    Add-Paragraph -Document $doc -Text 'Завдання 2. Автопідключення класів' -Size 14 -Bold $true
    Add-Paragraph -Document $doc -Text 'Для автоматичного підключення класів створено файл autoload.php. У ньому використано функцію spl_autoload_register.' -Size 14
    Add-Paragraph -Document $doc -Text 'Лістинг програми:' -Size 14 -Bold $true
    Add-CodeBlock -Document $doc -FileName 'autoload.php' -Code (Get-CodeText 'task1_4\autoload.php')
    Add-ResultPlace -Document $doc -Number 2
    Write-Log 'added task 2'

    Add-Paragraph -Document $doc -Text 'Завдання 3. Неймспейси' -Size 14 -Bold $true
    Add-Paragraph -Document $doc -Text 'У класах використано простори імен Models, Controllers і Views. Автозавантаження формує шлях до файлу класу з урахуванням namespace.' -Size 14
    Add-Paragraph -Document $doc -Text 'Лістинг програми:' -Size 14 -Bold $true
    Add-CodeBlock -Document $doc -FileName 'autoload.php' -Code (Get-CodeText 'task1_4\autoload.php')
    Add-ResultPlace -Document $doc -Number 3
    Write-Log 'added task 3'

    Add-Paragraph -Document $doc -Text 'Завдання 4. Перевірка автопідключення класів з неймспейсами' -Size 14 -Bold $true
    Add-Paragraph -Document $doc -Text 'У файлі index.php підключено autoload.php, створено об''єкти UserModel, UserView і UserController та виведено результат їх роботи.' -Size 14
    Add-Paragraph -Document $doc -Text 'Лістинг програми:' -Size 14 -Bold $true
    Add-CodeBlock -Document $doc -FileName 'index.php' -Code (Get-CodeText 'task1_4\index.php')
    Add-ResultPlace -Document $doc -Number 4
    Write-Log 'added task 4'

    Add-Paragraph -Document $doc -Text 'Завдання 5. Створення класу Circle' -Size 14 -Bold $true
    Add-Paragraph -Document $doc -Text 'Створено клас Circle з полями x, y і radius. У класі реалізовано конструктор, метод __toString(), а також GET і SET методи.' -Size 14
    Add-Paragraph -Document $doc -Text 'Лістинг програми:' -Size 14 -Bold $true
    Add-CodeBlock -Document $doc -FileName 'Circle.php' -Code (Get-CodeText 'task5_6\Circle.php')
    Add-ResultPlace -Document $doc -Number 5
    Write-Log 'added task 5'

    Add-Paragraph -Document $doc -Text 'Завдання 6. Модифікатори доступу' -Size 14 -Bold $true
    Add-Paragraph -Document $doc -Text 'Поля класу Circle зроблено private. Також реалізовано метод isIntersecting(), який перевіряє перетин двох кіл за відстанню між центрами.' -Size 14
    Add-Paragraph -Document $doc -Text 'Лістинг програми:' -Size 14 -Bold $true
    Add-CodeBlock -Document $doc -FileName 'index.php' -Code (Get-CodeText 'task5_6\index.php')
    Add-ResultPlace -Document $doc -Number 6
    Write-Log 'added task 6'

    Add-Paragraph -Document $doc -Text 'Завдання 7. Статичні властивості і методи' -Size 14 -Bold $true
    Add-Paragraph -Document $doc -Text 'Створено директорію text з трьома текстовими файлами. У класі FileManager реалізовано статичне поле для шляху до директорії та методи read(), write() і clear().' -Size 14
    Add-Paragraph -Document $doc -Text 'Лістинг програми:' -Size 14 -Bold $true
    Add-CodeBlock -Document $doc -FileName 'FileManager.php' -Code (Get-CodeText 'task7\FileManager.php')
    Add-CodeBlock -Document $doc -FileName 'index.php' -Code (Get-CodeText 'task7\index.php')
    Add-ResultPlace -Document $doc -Number 7
    Write-Log 'added task 7'

    Add-Paragraph -Document $doc -Text 'Завдання 8. Наслідування' -Size 14 -Bold $true
    Add-Paragraph -Document $doc -Text 'Створено базовий клас Human і похідні класи Student та Programmer. У дочірніх класах додано власні поля і методи nextCourse() та addLanguage().' -Size 14
    Add-Paragraph -Document $doc -Text 'Лістинг програми:' -Size 14 -Bold $true
    Add-CodeBlock -Document $doc -FileName 'Human.php' -Code (Get-CodeText 'task8_10\Human.php')
    Add-CodeBlock -Document $doc -FileName 'Student.php' -Code (Get-CodeText 'task8_10\Student.php')
    Add-CodeBlock -Document $doc -FileName 'Programmer.php' -Code (Get-CodeText 'task8_10\Programmer.php')
    Add-ResultPlace -Document $doc -Number 8
    Write-Log 'added task 8'

    Add-Paragraph -Document $doc -Text 'Завдання 9. Абстрактні класи' -Size 14 -Bold $true
    Add-Paragraph -Document $doc -Text 'Клас Human зроблено абстрактним. Метод giveBirth() викликає захищений абстрактний метод birthMessage(), який реалізовано в класах Student і Programmer.' -Size 14
    Add-Paragraph -Document $doc -Text 'Лістинг програми:' -Size 14 -Bold $true
    Add-CodeBlock -Document $doc -FileName 'Human.php' -Code (Get-CodeText 'task8_10\Human.php')
    Add-ResultPlace -Document $doc -Number 9
    Write-Log 'added task 9'

    Add-Paragraph -Document $doc -Text 'Завдання 10. Інтерфейси' -Size 14 -Bold $true
    Add-Paragraph -Document $doc -Text 'Створено інтерфейс HouseCleaning з методами cleanRoom() і cleanKitchen(). Класи Student і Programmer реалізують ці методи через абстрактний клас Human.' -Size 14
    Add-Paragraph -Document $doc -Text 'Лістинг програми:' -Size 14 -Bold $true
    Add-CodeBlock -Document $doc -FileName 'HouseCleaning.php' -Code (Get-CodeText 'task8_10\HouseCleaning.php')
    Add-CodeBlock -Document $doc -FileName 'index.php' -Code (Get-CodeText 'task8_10\index.php')
    Add-ResultPlace -Document $doc -Number 10
    Write-Log 'added task 10'

    Add-Paragraph -Document $doc -Text 'Висновок' -Size 16 -Bold $true
    Add-Paragraph -Document $doc -Text 'Під час виконання лабораторної роботи я навчився використовувати основні принципи об''єктно-орієнтованого програмування в PHP. Було реалізовано класи, наслідування, інтерфейси, абстрактні методи, простори імен та автозавантаження класів. Також було закріплено роботу зі статичними властивостями і методами.' -Size 14

    $headerFooterAfter = Get-HeaderFooterText -Document $doc
    Write-Log 'read header/footer after'
    if ($headerFooterBefore -ne $headerFooterAfter) {
        throw 'Header/footer text changed before save.'
    }

    $doc.Save()
    Write-Log 'saved working doc'
    $doc.Close($false)

    Copy-Item -LiteralPath $sourceDoc.FullName -Destination $targetDoc -Force
    Write-Log 'copied final doc'

    $checkDoc = $word.Documents.Open($targetDoc, $false, $true)
    $checkHeaders = Get-HeaderFooterText -Document $checkDoc
    $checkDoc.Close($false)

    if ($headerFooterBefore -ne $checkHeaders) {
        throw 'Header/footer text differs after saving the DOCX file.'
    }

    Write-Host "DONE: $targetDoc"
    Write-Host 'CHECK: header/footer text preserved'
}
finally {
    if ($doc -and -not $doc.Saved) {
        $doc.Close($false)
    }
    $word.Quit()
}
