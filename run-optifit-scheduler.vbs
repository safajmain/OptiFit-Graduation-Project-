
Set WshShell = CreateObject("WScript.Shell")

projectPath = "C:\Users\user\OneDrive\Desktop\OptiFit-Graduation-Project"

WshShell.CurrentDirectory = projectPath

command = "cmd.exe /c cd /d """ & projectPath & """ && ""C:\xampp\php\php.exe"" artisan schedule:run >> """ & projectPath & "\storage\logs\scheduler-task.log"" 2>&1"

exitCode = WshShell.Run(command, 0, True)
