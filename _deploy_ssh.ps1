$pass = "Mazaya@654"
$secure = ConvertTo-SecureString $pass -AsPlainText -Force
$cred = New-Object System.Management.Automation.PSCredential ("u542108356", $secure)

$files = @{
    "routes/api.php" = Get-Content "_deploy_routes_api_php_b64.txt" -Raw
    "app/Http/Controllers/Api/MobileHomeController.php" = Get-Content "_deploy_app_Http_Controllers_Api_MobileHomeController_php_b64.txt" -Raw
    "app/Http/Controllers/Api/MobileAuthController.php" = Get-Content "_deploy_app_Http_Controllers_Api_MobileAuthController_php_b64.txt" -Raw
    "app/Http/Controllers/Api/MobileAccountController.php" = Get-Content "_deploy_app_Http_Controllers_Api_MobileAccountController_php_b64.txt" -Raw
}

$cmds = @()
foreach ($f in $files.GetEnumerator()) {
    $cmds += "echo '$($f.Value)' | base64 -d > htdocs/$($f.Key)"
}
$cmd = $cmds -join " && "
Write-Output $cmd
