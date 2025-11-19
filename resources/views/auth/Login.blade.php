@if($errors->any)
<ul>
    {!!implode('',$errors->all('<li>:message</li>'))!!}
</ul>
@endif
<form action="authenticate" method="post">
    <label for="email"><input type="email" name="email" id="email" placeholder="Enter your Email" ></label><br>
    <label for="password"><input type="password" name="password" id="password" placeholder="Enter your password"></label><br>
    <input type="submit" value="login">
    @csrf
</form>