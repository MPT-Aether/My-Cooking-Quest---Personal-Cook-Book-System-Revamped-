(function () {
  "use strict";

  const Interfaces = {
    Identifiable: ["getId", "getDisplayName"],
    Contributor: ["canCreateProcedures", "getContributorName"],
  };

  function implementsInterface(object, interfaceName) {
    return Interfaces[interfaceName].every((method) => typeof object[method] === "function");
  }

  class PasswordHasher {
    static randomHex(byteCount) {
      return Array.from(crypto.getRandomValues(new Uint8Array(byteCount)), (b) =>
        b.toString(16).padStart(2, "0")
      ).join("");
    }

    static async hash(plainPassword, salt) {
      if (!window.crypto || !window.crypto.subtle) {
        throw new Error("Open this site through localhost (or https) to use accounts.");
      }
      const data = new TextEncoder().encode(salt + plainPassword);
      const bytes = new Uint8Array(await crypto.subtle.digest("SHA-256", data));
      return Array.from(bytes, (b) => b.toString(16).padStart(2, "0")).join("");
    }
  }

  class Account {
    // Lesson 2: one shared counter for ALL accounts created while the page is open
    static #totalCreated = 0;
    static get totalCreated() {
      return Account.#totalCreated;
    }

    static isValidEmail(email) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(email).trim());
    }

    #id;
    #name;
    #email;

    constructor(name, email = "", id = null) {
      if (new.target === Account) {
        throw new TypeError("Account is abstract. Create a GuestAccount or a MemberAccount.");
      }
      this.#id = id;
      this.#name = "";
      this.#email = String(email).trim().toLowerCase();
      this.setName(name);
      Account.#totalCreated++;
    }

    getId() {
      return this.#id;
    }
    getName() {
      return this.#name;
    }
    getEmail() {
      return this.#email;
    }
    isGuest() {
      return this.getRole() === "Guest";
    }

    setName(newName) {
      const cleaned = String(newName ?? "").trim();
      if (cleaned === "") throw new Error("Please enter your full name.");
      if (cleaned.length > 40) throw new Error("A name can have at most 40 characters.");
      this.#name = cleaned;
    }

    getRole() {
      throw new Error("getRole() must be implemented by the subclass.");
    }
    canCreateProcedures() {
      throw new Error("canCreateProcedures() must be implemented by the subclass.");
    }

    getDisplayName() {
      return this.#name;
    }
    getContributorName() {
      return this.#name;
    }
    describe() {
      return `${this.getRole()}: ${this.getDisplayName()}`;
    }
  }

  class GuestAccount extends Account {
    constructor(id = null) {
      super("Guest", "", id); 
    }
    getRole() {
      return "Guest";
    }
    canCreateProcedures() {
      return true; 
    }
    
    getContributorName() {
      return `Guest-${String(this.getId() ?? "").slice(-4).toUpperCase() || "0000"}`;
    }
    getDisplayName() {
      return "Guest";
    }
  }

  
  class MemberAccount extends Account {
    #passwordHash;
    #salt;

    
    constructor(name, email = "", passwordHash = "", salt = "", id = null) {
      super(name, email, id ?? `member_${PasswordHasher.randomHex(8)}`); 
      this.#passwordHash = passwordHash;
      this.#salt = salt;
    }

    static async fromPassword(name, email, plainPassword) {
      const salt = PasswordHasher.randomHex(16);
      return new MemberAccount(name, email, await PasswordHasher.hash(plainPassword, salt), salt);
    }

    getRole() {
      return "Member";
    }
    canCreateProcedures() {
      return true;
    }
    async verifyPassword(plainPassword) {
      return (await PasswordHasher.hash(plainPassword, this.#salt)) === this.#passwordHash;
    }

    toRecord() {
      return { id: this.getId(), name: this.getName(), salt: this.#salt, hash: this.#passwordHash };
    }
  }

 
  class AccountManager {
    static #ACCOUNTS_KEY = "mcq_accounts"; 
    static #SESSION_KEY = "mcq_session"; 
    static #GUEST_KEY = "mcq_guest_id";

    #readAccounts() {
      try {
        return JSON.parse(localStorage.getItem(AccountManager.#ACCOUNTS_KEY)) ?? {};
      } catch (error) {
        return {};
      }
    }

    #writeAccounts(records) {
      localStorage.setItem(AccountManager.#ACCOUNTS_KEY, JSON.stringify(records));
    }

    async register(...args) {
      let name, email, password, confirm;
      if (args.length === 1 && typeof args[0] === "object" && args[0] !== null) {
        ({ name, email, password, confirm } = args[0]);
      } else if (args.length === 3 || args.length === 4) {
        [name, email, password, confirm] = args;
      } else {
        throw new Error("register() needs (name, email, password[, confirm]) or one object.");
      }

      if (!Account.isValidEmail(email)) throw new Error("Please enter a valid email address.");
      if (String(password).length < 8) throw new Error("Your password needs at least 8 characters.");
      if (confirm !== undefined && password !== confirm) throw new Error("The two passwords do not match.");

      const records = this.#readAccounts();
      const key = String(email).trim().toLowerCase();
      if (records[key]) throw new Error("An account with that email already exists. Try logging in.");

      const member = await MemberAccount.fromPassword(name, email, password); // validates the name
      records[key] = member.toRecord();
      this.#writeAccounts(records);
      localStorage.setItem(AccountManager.#SESSION_KEY, key);
      return member;
    }

    async login(email, password) {
      const key = String(email ?? "").trim().toLowerCase();
      const record = this.#readAccounts()[key];
      if (!record) throw new Error("Wrong email or password.");

      const member = new MemberAccount(record.name, key, record.hash, record.salt, record.id);
      if (!(await member.verifyPassword(String(password ?? "")))) throw new Error("Wrong email or password.");
      localStorage.setItem(AccountManager.#SESSION_KEY, key);
      return member;
    }

    logout() {
      localStorage.removeItem(AccountManager.#SESSION_KEY);
    }

    currentAccount() {
      const key = localStorage.getItem(AccountManager.#SESSION_KEY);
      const records = this.#readAccounts();
      const record = key ? records[key] : null;

      if (record) {
        if (!record.id) {
          record.id = `member_${PasswordHasher.randomHex(8)}`;
          this.#writeAccounts(records);
        }
        return new MemberAccount(record.name, key, record.hash, record.salt, record.id);
      }

      let guestId = localStorage.getItem(AccountManager.#GUEST_KEY);
      if (!guestId) {
        guestId = `guest_${PasswordHasher.randomHex(8)}`;
        localStorage.setItem(AccountManager.#GUEST_KEY, guestId);
      }
      return new GuestAccount(guestId);
    }

    static describeAll(accounts) {
      return accounts.map((account) => account.describe());
    }
  }

  window.mcqAccounts = {
    Account,
    GuestAccount,
    MemberAccount,
    AccountManager,
    PasswordHasher,
    Interfaces,
    implementsInterface,
    manager: new AccountManager(),
  };
})();