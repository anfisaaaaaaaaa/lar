<div class="input_container">
  <label for="{{$name}}">{{$placeholder}}</label>
  <input id="{{$name}}" type="{{$type ?? 'text'}}" name="{{$name}}" value="{{old($name)}}" placeholder="{{$placeholder}}" {{$params ?? ''}}>
  @error($name)
  <p class="error">{{$message}}</p>
  @enderror
</div>