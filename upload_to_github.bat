@echo off
echo ========================================
echo   Rastanman University SMS - GitHub Upload
echo ========================================
echo.

echo Step 1: Checking if Git is installed...
git --version >nul 2>&1
if errorlevel 1 (
    echo ERROR: Git is not installed or not in PATH
    echo Please install Git from: https://git-scm.com/download/win
    pause
    exit /b 1
)
echo ✅ Git is installed

echo.
echo Step 2: Initializing Git repository...
git init
if errorlevel 1 (
    echo ⚠️ Repository might already be initialized
)

echo.
echo Step 3: Configuring Git user (if not already configured)...
git config user.name "Biniyam Birhane"
git config user.email "bbiniyam887@gmail.com"
echo ✅ Git user configured

echo.
echo Step 4: Adding all files to Git...
git add .
echo ✅ Files added to staging

echo.
echo Step 5: Creating initial commit...
git commit -m "Initial commit: Rastanman University SMS - Complete Student Management System with Admin Panel, Registration System, and Department Management"
if errorlevel 1 (
    echo ⚠️ Commit might have failed (possibly no changes to commit)
)

echo.
echo Step 6: Setting up remote repository...
git remote remove origin >nul 2>&1
git remote add origin https://github.com/biniyam2121/rastanman-university-sms.git
echo ✅ Remote repository configured

echo.
echo Step 7: Setting main branch...
git branch -M main
echo ✅ Main branch set

echo.
echo Step 8: Pushing to GitHub...
echo NOTE: You may be prompted for your GitHub username and password/token
echo Username: biniyam2121
echo Password: Use your GitHub Personal Access Token (not your regular password)
echo.
git push -u origin main

if errorlevel 1 (
    echo.
    echo ❌ Push failed. This might be because:
    echo 1. Repository doesn't exist on GitHub yet
    echo 2. Authentication failed
    echo 3. Network issues
    echo.
    echo SOLUTION:
    echo 1. Go to https://github.com/biniyam2121
    echo 2. Create a new repository named: rastanman-university-sms
    echo 3. Make it PUBLIC
    echo 4. Don't initialize with README (we already have files)
    echo 5. Run this script again
    echo.
) else (
    echo.
    echo 🎉 SUCCESS! Your project has been uploaded to GitHub!
    echo.
    echo Repository URL: https://github.com/biniyam2121/rastanman-university-sms
    echo.
    echo Share this link with your friends:
    echo https://github.com/biniyam2121/rastanman-university-sms
    echo.
)

echo.
echo ========================================
echo   Upload Process Complete
echo ========================================
pause