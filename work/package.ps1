$ErrorActionPreference = 'Stop'
$submission='outputs\FinalProject_BSIT-3A&Eloreta.zip'
$include='outputs\portfolio','outputs\portfolio_db.sql','outputs\README.txt','outputs\Start Portfolio.cmd','outputs\launch.php'
Compress-Archive -LiteralPath $include -DestinationPath $submission -CompressionLevel Fastest -Force
$archive = [IO.Compression.ZipFile]::OpenRead((Resolve-Path -LiteralPath $submission))
try {
 foreach ($item in $archive.Entries) {
    if (!$item.Name) {continue}
    $s=$item.Open()
    try {
       $ziphash=(Get-FileHash -InputStream $s).Hash
       $original=(Get-FileHash -LiteralPath (Join-Path outputs $item.FullName)).Hash
       if($ziphash -ne $original){throw "Content mismatch in $($item.Name)"}
    } finally {$s.Dispose()}
 }
 "Verified all $($archive.Entries.Count) entries."
} finally {$archive.Dispose()}
Get-Item -LiteralPath $submission | Select-Object Name,Length
Expand-Archive -LiteralPath $submission -DestinationPath 'work/unpacked' -Force

