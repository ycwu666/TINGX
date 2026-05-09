<form action="/students/{{ $student->id }}" method="POST">
    @csrf @method('PUT')
    姓名: <input name="name" value="{{ $student->name }}"><br>
    分数: <input name="score" value="{{ $student->score }}"><br>
    班级: <input name="class" value="{{ $student->class }}"><br>
    <button type="submit">更新</button>
</form>
