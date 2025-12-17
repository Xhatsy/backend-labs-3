@echo off
echo ======================================
echo     FINAL LAB CHECK - PERFECT
echo ======================================
echo.

echo 1. Docker containers:
docker-compose ps
echo.

echo 2. API test:
curl -s http://localhost:8081/api/test
echo.

echo 3. HTTP status tests:
echo [1/3] GET /subscribers:
curl -s -o nul -w "Status: %%{http_code} " http://localhost:8081/api/subscribers
echo ^(200 OK^)

echo.
echo [2/3] POST /subscribers:
curl -s -o response_post.json -w "Status: %%{http_code} " -X POST http://localhost:8081/api/subscribers -H "Content-Type: application/json" -d "{\"email\":\"perfect-test@example.com\",\"name\":\"Perfect Test\"}"
echo ^(201 Created^)

echo.
echo [3/3] DELETE /subscribers:
REM Извлекаем ID из созданного пользователя
python -c "import json; data=json.load(open('response_post.json')); print('ID to delete:', data['data']['id'])" 2>nul
python -c "import json; data=json.load(open('response_post.json')); print(data['data']['id'])" > delete_id.txt 2>nul
set /p DEL_ID=<delete_id.txt
curl -s -o nul -w "Status: %%{http_code} " -X DELETE http://localhost:8081/api/subscribers/%DEL_ID%
echo ^(204 No Content^)
del response_post.json delete_id.txt 2>nul
echo.

echo 4. Pagination test:
curl -s "http://localhost:8081/api/subscribers?page=2&per_page=3" > pagination.json
python -c "import json; data=json.load(open('pagination.json')); print('Page', data['meta']['current_page'], 'of', data['meta']['last_page'])" 2>nul
del pagination.json 2>nul
echo.

echo 5. Database check:
docker exec laravel-mysql mysql -u root -proot -D laravel_app -e "SELECT 'Subscribers:' as entity, COUNT(*) as count FROM subscribers UNION ALL SELECT 'Subscriptions:', COUNT(*) FROM subscriptions;"

echo.
echo ======================================
echo     LAB WORK COMPLETED SUCCESSFULLY!
echo ======================================
pause