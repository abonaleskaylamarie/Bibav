$port = 8080
$listener = New-Object System.Net.HttpListener
$listener.Prefixes.Add("http://localhost:$port/")
$listener.Start()
Write-Host "Server listening on http://localhost:$port/"
while ($listener.IsListening) {
    try {
        $context = $listener.GetContext()
        $requestUrl = $context.Request.Url.LocalPath
        if ($requestUrl -eq "/") { $requestUrl = "/index.html" }
        $localPath = Join-Path $PWD $requestUrl.Replace("/", "\")
        
        if (Test-Path $localPath -PathType Leaf) {
            $content = [System.IO.File]::ReadAllBytes($localPath)
            $context.Response.ContentLength64 = $content.Length
            
            $ext = [System.IO.Path]::GetExtension($localPath).ToLower()
            if ($ext -eq ".html") { $context.Response.ContentType = "text/html" }
            elseif ($ext -eq ".css") { $context.Response.ContentType = "text/css" }
            elseif ($ext -eq ".js") { $context.Response.ContentType = "application/javascript" }
            elseif ($ext -eq ".png") { $context.Response.ContentType = "image/png" }
            
            $context.Response.OutputStream.Write($content, 0, $content.Length)
        }
        else {
            $context.Response.StatusCode = 404
            $errorBytes = [System.Text.Encoding]::UTF8.GetBytes("404 Not Found")
            $context.Response.OutputStream.Write($errorBytes, 0, $errorBytes.Length)
        }
        $context.Response.Close()
    }
    catch {
        break
    }
}
