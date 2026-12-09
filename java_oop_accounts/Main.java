import java.nio.file.Path;
import java.util.ArrayList;
import java.util.List;

/** Console demo: run it with  javac *.java  then  java Main  - every lesson is marked below. */
public class Main {
    public static void main(String[] args) {
        AccountManager manager = new AccountManager(Path.of("accounts.txt"));

        // Lesson 7: abstract class - this line would NOT compile:  new Account("x");
        System.out.println("Who is using the site at first? -> " + manager.currentAccount().describe());

        // Lesson 3: overloading - the compiler picks the register() that matches the arguments
        MemberAccount ana = manager.register("Ana Reyes", "ana@example.com", "secret123");
        System.out.println("After sign up -> " + manager.currentAccount().describe());

        manager.logout();
        System.out.println("After log out -> " + manager.currentAccount().describe());

        try {
            manager.login("ana@example.com", "wrong-password");
        } catch (IllegalArgumentException error) {
            System.out.println("Bad login -> " + error.getMessage());
        }
        manager.login("ana@example.com", "secret123");
        System.out.println("Good login -> " + manager.currentAccount().describe());

        // Lesson 5: encapsulation - ana.name would not compile, we use getters and setters
        ana.setName("Ana R. Reyes");
        System.out.println("Name through the setter -> " + ana.getName());

        // Lesson 9: polymorphism - one list, two kinds of account
        List<Account> everyone = new ArrayList<>();
        everyone.add(new GuestAccount());
        everyone.add(ana);
        for (String line : AccountManager.describeAll(everyone)) System.out.println("  " + line);
        for (Account account : everyone) {
            System.out.println("  " + account.getRole() + " shows up as " + account.getContributorName()
                    + " | can share procedures: " + account.canCreateProcedures());
        }

        // Lesson 8: interface
        Identifiable thing = ana;
        System.out.println("As an Identifiable -> " + thing.getId().substring(0, 7) + "... " + thing.getDisplayName());

        // Lesson 2: static field and static method
        System.out.println("Accounts created so far (static) -> " + Account.getTotalCreated());
        System.out.println("Is 'abc' an email? (static) -> " + Account.isValidEmail("abc"));
        System.out.println("Members saved in accounts.txt -> " + manager.memberCount());
    }
}
