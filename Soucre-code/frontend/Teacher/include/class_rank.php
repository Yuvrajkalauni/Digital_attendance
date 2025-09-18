<table id="class-rank">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Subject</th>
                    <th>Average Attendance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $classesRank = getClassesRank($teacher->classes);
                    $count = 0;
                    foreach ($classesRank as $classRank){
                        ++$count;
                        $subject = getAttribute('Classes', 'subject', 'id', $classRank[0]);
                ?>
                <tr>
                    <td><?php echo $count; ?></td>
                    <td><?php echo $subject; ?></td>
                    <td><?php echo $classRank[1] . '%'; ?></td>
                </tr>
            <?php } ?>
            </tbody>
</table>
