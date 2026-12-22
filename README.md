# dcit201-assignment2-php-22477325-
a.Xixeshi-Adonu Daniel 22477325
b.https://github.com/adonudaniel/dcit201-assignment2-php-22477325-.git
c.
d.
e.
### Q1
Private:controls who can see or touch a property, whiles
readonly: locks its value so it can never be changed after it is first set
## why $studentId is public and readonly while $scores is private.
$studentId is public and readonly because a Students ID is safe to be viewed directly so one dont have to go through a getter method to be able to access it and also it is  readonly because of (data integrity),as StudentId is a unique Identifier(Primary Key) for the students which must not be duplicated or changed
whiles
$scores is private because student scores is a very sensiive data which must not be viewed and manipulated directly.Therefore must be kept private so outside code would not bypass addScore() and change the scores (We can say it is private because of data security)
