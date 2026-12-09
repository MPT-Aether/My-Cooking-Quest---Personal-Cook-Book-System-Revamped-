import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.ArrayList;
import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;

/** Creates accounts, logs people in and out, and remembers members in a plain text file (no database). */
public class AccountManager {

    private final Map<String, MemberAccount> members = new LinkedHashMap<>();   // key = email
    private final Path file;
    private MemberAccount loggedIn;                                              // null = guest
    private final GuestAccount guest = new GuestAccount();

    public AccountManager(Path file) {
        this.file = file;
        load();
    }

    // Lesson 3 - METHOD OVERLOADING: three register() methods, same name, different parameters
    public MemberAccount register(String name, String email, String password) {
        if (!Account.isValidEmail(email)) throw new IllegalArgumentException("Please enter a valid email address.");
        if (password == null || password.length() < 8) throw new IllegalArgumentException("Your password needs at least 8 characters.");
        String key = email.trim().toLowerCase();
        if (members.containsKey(key)) throw new IllegalArgumentException("An account with that email already exists. Try logging in.");

        MemberAccount member = MemberAccount.fromPassword(name, email, password);
        members.put(key, member);
        loggedIn = member;
        save();
        return member;
    }

    public MemberAccount register(String name, String email, String password, String confirmPassword) {
        if (!password.equals(confirmPassword)) throw new IllegalArgumentException("The two passwords do not match.");
        return register(name, email, password);
    }

    public MemberAccount register(MemberAccount alreadyBuilt) {
        members.put(alreadyBuilt.getEmail(), alreadyBuilt);
        save();
        return alreadyBuilt;
    }

    public MemberAccount login(String email, String password) {
        MemberAccount member = members.get(email == null ? "" : email.trim().toLowerCase());
        if (member == null || !member.verifyPassword(password)) throw new IllegalArgumentException("Wrong email or password.");
        loggedIn = member;
        return member;
    }

    public void logout() {
        loggedIn = null;
    }

    // Lesson 9 - POLYMORPHISM: the caller gets "an Account" and never needs to know which kind
    public Account currentAccount() {
        return loggedIn != null ? loggedIn : guest;
    }

    // Lesson 9 - one loop, many kinds of account, each one describing itself
    public static List<String> describeAll(List<? extends Account> accounts) {
        List<String> lines = new ArrayList<>();
        for (Account account : accounts) lines.add(account.describe());
        return lines;
    }

    public int memberCount() {
        return members.size();
    }

    // ----- a tiny text file instead of a database -----
    private void save() {
        List<String> lines = new ArrayList<>();
        for (MemberAccount member : members.values()) lines.add(member.toRecord());
        try {
            Files.write(file, lines);
        } catch (IOException e) {
            throw new IllegalStateException("Could not write " + file, e);
        }
    }

    private void load() {
        if (!Files.exists(file)) return;
        try {
            for (String line : Files.readAllLines(file)) {
                if (line.isBlank()) continue;
                MemberAccount member = MemberAccount.fromRecord(line);
                members.put(member.getEmail(), member);
            }
        } catch (IOException e) {
            throw new IllegalStateException("Could not read " + file, e);
        }
    }
}
