HTML version – use a web server (do not open files directly)

The browser blocks fetch() when pages are opened from the file system (file://).
Open the pages through your web server instead.

Examples (adjust port and path to match your MAMP setup):
  Registration: http://localhost:8888/Assignment2/html/register.html
  Login:        http://localhost:8888/Assignment2/html/login.html

Replace 8888 with your MAMP Apache port and Assignment2 with your project folder name.
