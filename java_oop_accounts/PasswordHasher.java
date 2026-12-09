import java.nio.charset.StandardCharsets;
import java.security.MessageDigest;
import java.security.NoSuchAlgorithmException;
import java.security.SecureRandom;

/** Lesson 2 - a class made only of STATIC helper methods (no object is ever created). */
public final class PasswordHasher {          // Lesson 6: final = cannot be extended
    private static final SecureRandom RANDOM = new SecureRandom();

    private PasswordHasher() { }              // nobody should create a PasswordHasher object

    public static String randomHex(int byteCount) {
        byte[] bytes = new byte[byteCount];
        RANDOM.nextBytes(bytes);
        return toHex(bytes);
    }

    public static String hash(String plainPassword, String salt) {
        try {
            MessageDigest sha = MessageDigest.getInstance("SHA-256");
            return toHex(sha.digest((salt + plainPassword).getBytes(StandardCharsets.UTF_8)));
        } catch (NoSuchAlgorithmException e) {
            throw new IllegalStateException("SHA-256 is not available", e);
        }
    }

    private static String toHex(byte[] bytes) {
        StringBuilder text = new StringBuilder();
        for (byte b : bytes) text.append(String.format("%02x", b));
        return text.toString();
    }
}
