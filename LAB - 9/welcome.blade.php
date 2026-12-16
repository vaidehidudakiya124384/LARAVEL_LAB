<h1>Home : First page </h1>

{{5 + 2 }}

<br><br>

{{ "Hello World " }}

{!! "<h1>Yahoo Baba<h1>"!!}

<!-- {{ "<script>alert('Yahoo Baba')</script>"}} -->

 <!-- @php

    $user = "Yahoo baba ";

@endphp 

{{$user}}  -->

@php
$names = ["Salman Khan ","John Abrahm","Shahid Kapoor "];
$user = "YahooBaba";
@endphp
<ul>
    @foreach ($names as $n)
        @if($loop->even)    
            <li style ="color:red;">{{ $n }}</li>
        @elseif($loop->odd)
            <li style ="color:green;">{{ $n }}</li>
        @endif
    @endforeach
</ul>

