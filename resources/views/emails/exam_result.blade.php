@component('mail::message')
Dear ocean-loving people,<br>
<p>We are excited to let you know the test result of the free online course "Exploring Ocean, Explore The Planet Earth 02".</p>

@if($data->status == 'PASS')
<p>Warmest congratulations on your achievement! Download your desired certificate from the link given below.</p>

@component('mail::button', ['url' => 'http://127.0.0.1:8000/certificate/'.$data->unique_id])
Download Certificate
@endcomponent
@endif

</p>Here is the result. Please do ckeck.</p><br>
<table>
    <tr>
        <th style="padding: 5px; border: 1px solid black">Student Name</th>
        <th style="padding: 5px; border: 1px solid black">Exam Title</th>
        <th style="padding: 5px; border: 1px solid black">Exam Total Marks</th>
        <th style="padding: 5px; border: 1px solid black">Your Total Marks</th>
        <th style="padding: 5px; border: 1px solid black">Status</th>
    </tr>
    <tr>
        <td style="padding: 5px; border: 1px solid black">{{ $data->student_name }}</td>
        <td style="padding: 5px; border: 1px solid black">{{ $data->exam_title }}</td>
        <td style="padding: 5px; border: 1px solid black">{{ $data->exam_mark }}</td>
        <td style="padding: 5px; border: 1px solid black">{{ $data->marks }}</td>
        <td style="padding: 5px; border: 1px solid black">{{ $data->status }}</td>
    </tr>
</table>

<p>A thousand thanks for your participation & collaboration. Wishing you good luck for a bright & prosperous future.</p>
<br>
With Thanks & Regards,<br>
Most. Israt Jahan<br>
Assistant Office Secretary<br>
Octophin.