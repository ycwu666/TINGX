<h1>学生列表</h1>
<a href=" ">添加学生</a >
<table border="1">
    <tr><th>ID</th><th>姓名</th><th>分数</th><th>班级</th><th>操作</th></tr>
    @foreach ($students as $s)
    <tr>
        <td>{{ $s->id }}</td>
        <td>{{ $s->name }}</td>
        <td>{{ $s->score }}</td>
        <td>{{ $s->class }}</td>
        <td>
            <a href="/students/{{ $s->id }}/edit">编辑</a >
            <form action="/students/{{ $s->id }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit">删除</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
