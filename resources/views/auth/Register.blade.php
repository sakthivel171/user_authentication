@if($errors->any())
<ul>
    {!! implode('',$errors->all('<li>:message</li>'))!!}
</ul>
@endif

<form action="store" method="post">
    @csrf
    <label for="name"><input type="text" id="name" name="name" placeholder="Enter your name"></label><br>
    <label for="email"><input type="email" id="email" name="email" placeholder="Enter your email"></label><br>
    <label for="password"><input type="password" id="password" name="password" placeholder="Enter your password"></label><br>
    <label for="password_confirmation"><input type="password" id="password_confirmation" name="password_confirmation" placeholder="Enter your password"></label><br>
    <input type="submit" value="Register">
</form>