# dcit201-assignment2-php--22465956-

- **Full Name:** Jesse Kwame Atta Owiredu
- **Student ID:** 22465956
- **Repository:** https://github.com/jesseofori4-bot/dcit201-assignment2-php--22465956-.git

## How to Run Each Question

Run from the repository root in your terminal:
```bash```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php

### Output of Each Question
 #### Question 1 output
Student: Ama Mensah (11223344)
Initial average: 0
array(1) {
  ["add DCIT 201 (84.5)"]=>
  bool(true)
}
array(1) {
  ["add MATH 205 (72.0)"]=>
  bool(true)
}
array(1) {
  ["add STAT 201 (105.0 - fail)"]=>
  bool(false)
}
array(1) {
  ["add DCIT 201 (duplicate - fail)"]=>
  bool(false)
}
array(1) {
  ["add dcit201 (bad format - fail)"]=>
  bool(false)
}
Courses count: 2
Average: 78.25
Grade DCIT 201: A
Grade MATH 205: B
Grade CSCD 201 (missing): N/A
Empty name rejected: Student name cannot be empty.
Invalid ID rejected: Student ID must be exactly 8 digits.
$scores access rejected: Cannot access private property StudentRecord::$scores
$studentId mutation rejected: Cannot modify readonly property StudentRecord::$studentId
#### Question 2 output
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-01-15
Fresh Milk 1L (FD-002) - GHS 28.00 | Expires: 2027-03-10
Desk Lamp (EL-010) - GHS 250.00 | Warranty: 12 months
Galaxy A55 (PH-101) - GHS 4200.00 | Warranty: 24 months | Storage: 256 GB

Expired food check: EXPIRED
Fresh food check: VALID

Phone after 10% discount: Galaxy A55 (PH-101) - GHS 3780.00 | Warranty: 24 months | Storage: 256 GB

array(2) {
  ["instanceof Product"]=>
  bool(true)
  ["parent_class"]=>
  string(14) "ElectronicItem"
}
Invalid discount rejected: Discount percentage must be between 0 and 100.
#### Question 3 output
Method: Mobile Money (MTN - 0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 4444 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total fees for GHS 200.00 across methods: GHS 10.50
Invalid phone rejected: Phone number must be 10 digits starting with 0.
#### Question 4 output
--- CSV ---
student,score
Ama,88
Kwame,76
Esi,92
Records: 3 | Generated on 2026-12-27

--- Markdown ---
# DCIT 201 Lab Scores

| student | score |
| --- | --- |
| Ama | 88 |
| Kwame | 76 |
| Esi | 92 |
Records: 3 | Generated on 2026-12-27

Saved CSV: output/lab_scores.csv
Saved MD:  output/lab_scores.md
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter

### Answer to README Questions
Question 1: Encapsulation
Difference between private and readonly: private restricts access to the property or method to the class that declares it, so external code and subclasses cannot read or write it directly. readonly (used here as public readonly string $studentId) controls mutability after initialization: external code can read the value, but once set in the constructor it cannot be reassigned.

Why $studentId is public readonly while $scores is private: $studentId is safe to inspect publicly as an immutable identifier, whereas $scores holds mutable academic records that must go through addScore() so course-code format, score bounds (0–100), and duplicate entries are enforced.


Question 2: Inheritance
Why SmartPhone can use $this->name but not $this->sku: In Product, $name is protected, so subclasses (FoodItem, ElectronicItem, and SmartPhone) inherit access to it. $sku is private, so only Product itself can access it directly; subclasses must use getSku().
Overriding getSku() in FoodItem: Because getSku() is declared final in Product, attempting to override it in FoodItem causes a PHP fatal error. My exact error:

"Cannot override final method Product::getSku()"

Question 3: Polymorphism
How checkout() varies without changing: checkout(PaymentMethod $method, float $amount) depends only on the PaymentMethod interface. At runtime, PHP dispatches $method->getName() and $method->getFee($amount) to whichever concrete class was passed, so each payment type produces its own name, fee, and total without if, switch, or instanceof checks in checkout().
Adding a new payment type (e.g., gift voucher):
Add: A new GiftVoucher class implementing PaymentMethod (with its own getName() and getFee() logic), plus instantiating it where you build your payment methods.
Do not change: PaymentMethod and checkout().

Question 4: Abstraction
Why export() is final while formatHeader() and formatRow() are abstract: export() implements the template method—it fixes the sequence (header, rows, footer) so every exporter follows the same structure. formatHeader() and formatRow() are abstract because CSV and Markdown format those sections differently and must be implemented by each subclass.
Roles of interface, abstract class, and trait:
Exportable (interface) defines the public exporting contract (export, getFileExtension) for any type that can be exported.
ReportExporter (abstract class) provides shared state ($title, $date), the final export() workflow, default formatFooter(), and abstract formatting hooks.
Timestampable (trait) provides reusable stamp() behavior that can be mixed into classes without forcing single-inheritance coupling.

### AI Usage Statement
Yes. I used an AI assistant to draft initial PHP structures for Questions 1–4, troubleshoot IDE warnings and organize the README.md outline, and I reviewed, edited, ran, and verified every file myself.