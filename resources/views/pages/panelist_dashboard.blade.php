<html>
    <body>
         <center>
            <div style="text-align:right;">
          <a href="{{url('/panelist_dashboard')}}">Dashboard|</a>
          <!-- <a href="{{url('/vacancy')}}">Vacancy|</a> -->
          <!-- <a href="{{url('/register')}}">Register|</a> -->
         <form action="{{url('/logout')}}" method="post">
            @csrf
             <input type="submit" value="logout">
           </form>
          </div><br>

          <h1>Panelist Dashboard</h1>
        </center>

    </body>
</html>