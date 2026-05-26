
@for ($i = 0; $i < count($spek); $i++)
<table>
    <thead>
        <tr>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Satuan</th>
            <th>Spek</th>
        </tr>
    </thead>
    <tbody>
        @for ($j = 0; $j < count($spek[$i]); $j++)
            <tr>
                @for ($k = 0; $k < count($spek[$i][$j]); $k++)
                    <td>{{$spek[$i][$j][$k]}}</td>
                @endfor
            </tr>
        @endfor
    </tbody>
</table>
@endfor
