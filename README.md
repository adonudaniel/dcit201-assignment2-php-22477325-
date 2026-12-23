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
### Q2
SmartPhone can use $this->name because it is been declared as protected in the parent class"Product" which means it can be accessed by subclasses too but
SmartPhone cannot use $this->sku because it is declared as private which means it cannot be used by other classes even sub-classes

Error: Cannot override final method Product::getSku()
Explaination:When the final keyword is used on a method it means no cubclass is allowed to change or override it
FootItem is a subclass of Product bso when it tries to overrides a final method in product it will throw in an error

