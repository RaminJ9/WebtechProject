  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/todolistpage.css')}}">
    <title>Document</title>
  </head>
<!-- this is the view part of the mvc -->
  <body>
  <header class="homePageNavBar">
      <div>
        <a href="{{route('homepage')}}">
          <img
            src="{{asset('images/calender-png-homebutton1.png')}}"
            id="imageIdHomebutton"
            alt=""
          />
        </a>
      </div>

      <div>
        <p id="nameOfSite">The Todo List</p>
      </div>


      <div>
        <a href="{{route('accountpage')}}">
          <img id="login" src="{{asset('images/user-account.png')}}" alt="" />
        </a>
      </div>
    </header>

    <h1>Product</h1>

    <a href="{{route('todolistpage')}}" dusk="to-create" class="button">Create a Task</a>

    <div>
        @if(session()->has('success'))
            <div dusk="success-msg">
                {{session('success')}}
            </div>
        @endif
    </div>
    <div>

        <table class="table">
            <tr>
                <th>Check</th>
                <th>Name</th>
                <th>Time</th>
                <th>Date</th>
                <th>See More</th>
                <th>Edit</th>
                <th>Delete</th>
                @foreach($tasks as $task)
                <tr>
                        <td><input type="checkbox"></td>
                        <td>{{$task->name}}</td>
                        <td>{{$task->time}}</td>
                        <td>{{$task->date}}</td>
                        <td>
                            <a href="{{route('showmorepage',['task'=>$task])}}" class="button" >Show All Info</a>
                        </td>
                        <td> <!-- the product inside the [] is to know which product ur editing -->
                            <!-- the product which is being arrowed, is the current product in the foreach loop -->
                            <!-- Remember to do the ['task' =>$task] part, u need to cuz, it tells u which task it is ur editing deleting updating and whatever -->
                            <a href="{{route('editpage', ['task'=>$task])}}" class="button" dusk="to-edit">Edit</a>
                        </td>
                        <td>
                            <!-- when i say product thingy, it means. what is being affected, it is this(being product this instance) -->
                            <form action="{{route('deletetask', ['task' => $task])}}" method="post">
                                @csrf
                                @method('delete')
                                <input class="button" type="submit" value="Delete">
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tr>
        </table>
    </div>


  </body>
  </html>