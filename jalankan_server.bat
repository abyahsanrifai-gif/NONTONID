@echo off
title Server Python NontonID
echo Memulai 3 Server Python NontonID...
echo --------------------------------------------------

start cmd /k "cd /d assets\backend_python && python app.py"
start cmd /k "cd /d assets\backend_python && python app_search.py"
start cmd /k "cd /d assets\backend_python && python app_movies.py"

echo --------------------------------------------------
echo Sukses! Tiga terminal backend udah meluncur, bray! 😎🔥
pause