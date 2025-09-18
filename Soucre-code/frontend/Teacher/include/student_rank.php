<table id="student-rank">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Attendance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $studentsRank = getStudentsRank($teacher->classes);
                    $count = 0;
                    foreach ($studentsRank as $studentRank){
                        ++$count;
                        $student = getStudentName($studentRank[0]);
                        $subject = getAttribute('Classes', 'subject', 'id', $studentRank[1]);
                ?>
                <tr>
                    <td><?php echo $count; ?></td>
                    <td><?php echo $student; ?></td>
                    <td><?php echo $subject; ?></td>
                    <td><?php echo $studentRank[2] . '%'; ?></td>
                </tr>
            <?php } ?>
            </tbody>
</table>
