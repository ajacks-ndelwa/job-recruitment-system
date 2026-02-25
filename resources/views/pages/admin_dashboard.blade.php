<html>
    <body>
         <center>
           <center>
            <div style="text-align:right;">
          <a href="{{url('/admin_dashboard')}}">Dashboard|</a>
          <a href="{{url('/add_job')}}">Post Job|</a>
          <a href="{{url('/view_jobs')}}">Uploaded Jobs|</a>
           <form action="{{url('/logout')}}" method="post">
            @csrf
             <input type="submit" value="logout">
           </form>
          
          </div><br>

          <h1>Admin Dashboard</h1>
        </center>

    </body>
</html>