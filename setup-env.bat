@echo off
echo Creating .env file...
copy env-template.txt .env
echo.
echo .env file created successfully!
echo.
echo Now generating application key...
C:\wamp64\bin\php\php8.1.0\php.exe artisan key:generate
echo.
echo Setup complete!
pause

