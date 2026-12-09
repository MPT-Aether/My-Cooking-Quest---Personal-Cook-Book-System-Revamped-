OOP ACCOUNTS - Java version
===========================
Run it:   javac *.java      then      java Main

The website uses the SAME design written in JavaScript (js/accounts.js), because a web page
cannot run Java. Class names and method names match, so you can explain one with the other.

Lesson                  Where to look
----------------------  -------------------------------------------------------------
1 Designing methods     naming (getName, canCreateProcedures, isGuest) and private/public in every class
2 Static fields/methods Account.totalCreated, Account.isValidEmail(), PasswordHasher, MemberAccount.fromPassword()
3 Method overloading    AccountManager.register(...) has 3 versions
4 Constructors          MemberAccount has 5 constructors that chain with this(...) and super(...)
5 Encapsulation         private fields in Account; getName()/setName(), isGuest()
6 Inheritance           GuestAccount and MemberAccount extend Account
7 Abstract classes      Account (abstract getRole() and canCreateProcedures())
8 Interfaces            Identifiable, implemented by Account
9 Polymorphism          AccountManager.currentAccount(), describeAll(), getContributorName() overridden

Members are saved to a plain text file (accounts.txt) when you run it - no database.
