<form action="/students" method="POST">
    @csrf
    姓名: <input name="name"><br>
    分数: <input name="score"><br>
    班级: <input name="class"><br>
    <button type="submit">提交</button>
</form>
