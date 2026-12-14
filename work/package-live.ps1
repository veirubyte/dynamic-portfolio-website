$ErrorActionPreference = 'Stop'
# Same contents and verification as package.ps1, but reads files with shared access so it also works
# while the local launcher (which keeps launch.php open) is running.
Add-Type -AssemblyName System.IO.Compression, System.IO.Compression.FileSystem
$root = (Resolve-Path 'outputs').Path
$submission = Join-Path $root 'FinalProject_BSIT-3A&Eloreta.zip'
$files = @()
$files += Get-ChildItem -LiteralPath (Join-Path $root 'portfolio') -Recurse -File
foreach ($name in 'portfolio_db.sql','README.txt','Start Portfolio.cmd','launch.php') { $files += Get-Item -LiteralPath (Join-Path $root $name) }
if (Test-Path -LiteralPath $submission) { Remove-Item -LiteralPath $submission -Force }
$zip = [IO.Compression.ZipFile]::Open($submission, 'Create')
try {
    foreach ($file in $files) {
        $entryName = $file.FullName.Substring($root.Length + 1).Replace('\','/')
        $entry = $zip.CreateEntry($entryName, [IO.Compression.CompressionLevel]::Fastest)
        $in = New-Object IO.FileStream($file.FullName, 'Open', 'Read', 'ReadWrite,Delete')
        $out = $entry.Open()
        try { $in.CopyTo($out) } finally { $out.Dispose(); $in.Dispose() }
    }
} finally { $zip.Dispose() }
$archive = [IO.Compression.ZipFile]::OpenRead($submission)
try {
    foreach ($item in $archive.Entries) {
        $s = $item.Open()
        try {
            $ziphash = (Get-FileHash -InputStream $s).Hash
            $fs = New-Object IO.FileStream((Join-Path $root $item.FullName), 'Open', 'Read', 'ReadWrite,Delete')
            try { $original = (Get-FileHash -InputStream $fs).Hash } finally { $fs.Dispose() }
            if ($ziphash -ne $original) { throw "Content mismatch in $($item.Name)" }
        } finally { $s.Dispose() }
    }
    "Verified all $($archive.Entries.Count) entries."
} finally { $archive.Dispose() }
Get-Item -LiteralPath $submission | Select-Object Name,Length
Expand-Archive -LiteralPath $submission -DestinationPath 'work/unpacked' -Force
