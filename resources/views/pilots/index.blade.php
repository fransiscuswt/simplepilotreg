<x-layout>
  <section>
    Index page

    <ul>
      @foreach($pilots as $pilot)
        <li>
          <h3>{{$pilot->id}}</h3>
          <h5>{{ $pilot->first_name}}</h5>
          <h5>{{ $pilot->last_name}}</h5>
          <p>{{ $pilot->date_of_birth}}</p>
          <p>{{ $pilot->address}}</p>
        </li>
      @endforeach
    </ul>
  </section>
</x-layout>