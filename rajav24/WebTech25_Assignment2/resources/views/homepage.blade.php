<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Todo List</title>
    <link rel="stylesheet" href="{{ asset('css/homepagestyle.css') }}">
</head>
<body>
    <!-- Navigation bar that follows the -->
    <header class="homePageNavBar">
      <!-- home page logo / link -->
      <div>
        <a href="{{route('homepage')}}">
            <img src="{{asset('images/calender-png-homebutton1.png')}}" id="imageIdHomebutton" alt=""/>
        </a>
      </div>
      <!-- name -->
      <div>
        <p id="nameOfSite">The Todo List</p>
      </div>
      <!-- account page logo / link -->
      <div>
        <a href="{{route('accountpage')}}" >
            <img id="login" src="{{asset('images/user-account.png')}}" alt="">
        </a>
      </div>
    </header>


    <!-- main part of the landing page that takes you to the "main" part, 
     where the actual stuff of the website will be -->
    <main id="mainbodyHomepage" >

        <div id="mainbodyLeftside">
            <h1>The Todo List</h1>
            <p>Never lose track of your tasks</p>
            <a href="{{route('showcasepage')}}"> <!-- takes u to todolist view -->
              <button id="landingpageButton" class="buttonClass" >Get Started</button>
            </a>
        </div>
    </main>
    

    <!-- footer for the landing page, where further information will be given about anything -->
    <footer id="homepageFooter">
      <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut incidunt sit laborum fugit vel, repudiandae illum aut molestias alias rem minima esse, dolore adipisci, numquam quis reprehenderit distinctio corrupti possimus.</p>
    </footer>


</body>
</html>