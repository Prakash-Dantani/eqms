<h2>
    Training Report : {{ ucfirst($type) }}
</h2>


<table border="1" width="100%">

    <tr>

        <th>ID</th>

        <th>Data</th>

    </tr>


    @foreach($data as $row)

    <tr>

        <td>
            {{ $row->id ?? '' }}
        </td>


        <td>
            {{ json_encode($row) }}
        </td>


    </tr>


    @endforeach


</table>