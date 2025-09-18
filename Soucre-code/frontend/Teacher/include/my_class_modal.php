<div id="addStudents" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <span class="close-button">&times;</span>
            <h2>Select Students to Add them to the Class</h2>
        </div>
        <div class="modal-body">
            <form action="" method="post">

                <table>
                    <thead>
                    <tr >
                        <!--<th>Class Roll Number</th>-->
                        <th class="choice_column">Choose</th>
                        <th>Roll Number</th>
                        <th>Student Name</th>
                    <tr>
                    </thead>
                    <tbody>
                <?php
                $students = getContentsOf($teacher->currentClass);
                $eligible_students = getEligibleStudents($faculty, $programme, $semester);
                foreach ( $eligible_students as $eligible_student){
                    foreach ($students as $student){
                        if (in_array($eligible_student[0], $student))
                            // skip if student is already in class!
                            continue 2;
                    }
                            $name = $eligible_student[1] . ' ' . $eligible_student[2];
                            $addStudent = $eligible_student[0] . '@' . $eligible_student[1] . '@' . $eligible_student[2] . '@' . $class;
                            ?>
                        <tr>
                    <td><input type="checkbox" name="add_student[]" value="<?php echo $addStudent;?>" ></td>
                            <td><label><?php echo $eligible_student[0]; ?></label></td>
                            <td><label><?php echo $name; ?></label></td>
                        </tr>
                <?php } ?>
                    </tbody>
                </table>
                <div class="modal-footer">
                    <button type="submit" name="add_students" id="confirm-btn">Confirm</button>
                    <button id="cancel-btn">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="removeStudents" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <span class="close-button2">&times;</span>
            <h2>Select Students to Remove them from the Class</h2>
        </div>
        <div class="modal-body">
            <form action="" method="post">

                <table>
                    <thead>
                    <tr >
                        <!--<th>Class Roll Number</th>-->
                        <th class="choice_column">Choose</th>
                        <th>Roll Number</th>
                        <th>Student Name</th>
                    <tr>
                    </thead>
                    <tbody>
                    <?php
                    $students = getContentsOf($teacher->currentClass);
                    foreach ( $students as $student){
                        $name = $student[1] . ' ' . $student[2];
                        $removeStudent = $student[0] . '@' . $class;
                        ?>
                        <tr>
                            <td><input type="checkbox" name="remove_student[]" value="<?php echo $removeStudent;?>" ></td>
                            <td><label><?php echo $student[0]; ?></label></td>
                            <td><label><?php echo $name; ?></label></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
                <div class="modal-footer">
                    <button type="submit" name="remove_students" id="confirm-btn2">Confirm</button>
                    <button id="cancel-btn2">Cancel</button>
                </div>
            </form>
        </div>

    </div>
</div>