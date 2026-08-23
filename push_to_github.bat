@echo off
cd /d "%~dp0"
echo Initializing Git repository...
git init
git add .
git commit -m "Initial commit - Employee Management System (empms)"
git branch -M main
git remote remove origin 2>nul
git remote add origin https://github.com/kirubaran9-hub/empms.git
echo.
echo Pushing to GitHub (https://github.com/kirubaran9-hub/empms.git)...
git push -u origin main
echo.
pause
