<?php

class Account {
    private $id ;
    private $name ;
    private $balance ;
    public function __construct($id, $name, $balance) {
        if ($balance < 0) {
            throw new InvalidArgumentException("Balance cannot be negative.");
        }
        $this->id = $id;
        $this->name = $name;
        $this->balance = $balance;
    }
    public function getId() {
        return $this->id;
    }
    public function getName() {
        return $this->name;
    }
    public function getBalance() {
        return $this->balance;
    }
    public function getInfo() {
        return "ID: " . $this->id . " \nName: " . $this->name . " \nBalance: " . $this->balance;
    }

    public function setBalance($balance) {
        if ($balance < 0) {
            throw new InvalidArgumentException("Balance cannot be negative.");
        }
        $this->balance = $balance;
        return true;
    }
    public function deposit($amount) {
        if ($amount <= 0) {
            return false;
        }
        $this->balance += $amount;
        return true;
    }
    public function withdraw($amount) {
        if ($amount <=0 ) {
            return false;
        }
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
            return true;
        } 
        else return false;
    }

    public function hasSufficientBalance($amount) {
        return $amount >0 && $this->balance >= $amount;
    }

    public function transfer($amount, Account $acc) {
        if ($this->getId() === $acc->getId()) {
            echo "Cannot transfer to the same account.";
            return false;
        }
        if ($this->hasSufficientBalance($amount)) {
            if ( $this->withdraw($amount) && $acc->deposit($amount) )
            return true;
        } 
        else return false;
    }
    
}


class Bank {
    private $accounts = [];
    
    public function addAccount(Account $acc) {
        if (isset($this->accounts[$acc->getId()])) {
            return false;
        }

        $this->accounts[$acc->getId()] = $acc;
        return true;
    }
    
    public function getAccount($id) {
        return isset($this->accounts[$id]) ? $this->accounts[$id] : null;
    }

    public function getAccounts() {
        return $this->accounts;
    }   

    public function transfer($fromId, $toId, $amount) {
        $fromAcc = $this->getAccount($fromId);
        $toAcc = $this->getAccount($toId);
        
        if ($fromAcc && $toAcc) {
            return $fromAcc->transfer($amount, $toAcc);
        }
        return false;
    }

    public function getTotalBalance() {
        $total = 0;
        foreach ($this->accounts as $acc) {
            $total += $acc->getBalance();
        }
        return $total;
    }

    public function getAccountsInfo() {
        $info = [];
        foreach ($this->accounts as $acc) {
            $info[] = $acc->getInfo();
        }
        return $info;
    }

    public function removeAccount($id) {
        if (isset($this->accounts[$id])) {
            unset($this->accounts[$id]);
            return true;
        }
        return false;
    }

    public function updateAccountBalance($id, $newBalance) {
        $acc = $this->getAccount($id);
        if ($acc ) {
            return $acc->setBalance($newBalance);
        }
        return false;
    }




}


class BankLogger {
    private $logs =[];
    public function log($message) {
        $this->logs[] = $message;
    }
    public function getLogs() {
        return $this->logs;
    }
}



$acc = new Account(1, "John Doe", 1000);
echo $acc->getBalance()."\n";
$acc->withdraw(500);
echo $acc->getBalance()."\n";
$acc->deposit(200);
echo $acc->getBalance()."\n";
echo $acc->getInfo()."\n";

?>