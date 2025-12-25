<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogingPage</title>
    <link rel="stylesheet" href="{{ asset('css/accountpagestyle.css') }}">
</head>
<body>
    <!-- Nav bar, will have the button / refference to go to homepage and login page-->
    <nav class="homePageNavBar">
      
      <div>
        <a href="{{route('homepage')}}">
            <img src="{{asset('images/calender-png-homebutton1.png')}}" id="imageIdHomebutton" alt=""/>
        </a>
      </div>
      <div>
        <p id="nameOfSite">The Todo List</p>
      </div>
      <div>
        <a href="{{route('accountpage')}}" >
            <img id="login" src="{{asset('images/user-account.png')}}" alt="">
        </a>
      </div>
    </nav>
    
    <main id="loginDivMainBlock">
        <p id="loginTitle" >Log In</p>
    </main>



</body>
</html>