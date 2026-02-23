<x-layout>


    @foreach($users as $user)
    <ul>
        <li>
            <x-card href="/friends/{{ $user['id'] }}" :highlight="$user['age'] > 23">

                <h3> {{$user['name']}}</h3>
            </x-card>
           </li>


    </ul>
    @endforeach
</x-layout>