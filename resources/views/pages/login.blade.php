<html>
    <body>
         <center>
            <div style="text-align:right;">
           <a href="{{url('/home')}}">Home|</a>
           <a href="{{url('/vacancy')}}">Vacancy|</a>
           <a href="{{url('/register')}}">Register|</a>
           <a href="{{url('/login')}}">Login</a>
          </div><br>

          <h1>Login Page</h1><br>
           @if($errors->any())
             <div style="color:red;">
                @foreach($errors->all() as $error)
                    <p>{{$error}}</p>
                @endforeach
            </div>
             @endif
          <form action="{{url('/auth_login')}}" method="post">
            @csrf
            
           
             <div>
               <label>Email</label>
               <input type="email" name="email">  
            </div><br>
           
             <div>
               <label>password</label>
               <input type="password" name="password">  
            </div><br>

            <div>
              
               <input type="submit" name="save" value="Login">  
            </div><br>
        </form>
        </center>

    </body>
</html>