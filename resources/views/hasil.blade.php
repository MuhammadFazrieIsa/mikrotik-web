<html>
    <body>
        @if ($username == "admin" && $password == "123")
            <script>
                alert("Login Berhasil!");
            </script>
            <div style="padding: 10px; background-color: #d4edda; color: #155724; 
            border: 1px solid #c3e6cb;">
                Login Berhasil!
            </div>
        @else
            <script>
                alert("Login failed. Please check your NIM and password.");
            </script>
            <div style="padding: 10px; background-color: #f8d7da; color: #721c24; 
            border: 1px solid #f5c6cb;">
                Login failed. Please check your NIM and password.
            </div>
        @endif
    </body>
</html>
