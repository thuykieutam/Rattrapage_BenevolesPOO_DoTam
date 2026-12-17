<?php

class ModelBenevole extends Model{
   private int $id;
   private string $nom;
   private string $email;
   private string $password;


   /**
    * Get the value of id
    *
    * @return int
    */
   public function getId(): int {
      return $this->id;
   }

   /**
    * Set the value of id
    *
    * @param int $id
    *
    * @return self
    */
   public function setId(int $id): self {
      $this->id = $id;
      return $this;
   }

   /**
    * Get the value of nom
    *
    * @return string
    */
   public function getNom(): string {
      return $this->nom;
   }

   /**
    * Set the value of nom
    *
    * @param string $nom
    *
    * @return self
    */
   public function setNom(string $nom): self {
      $this->nom = $nom;
      return $this;
   }
    /**
    * Set the value of email
    *
    * @param string $email
    *
    * @return self
    */
   public function setEmail(string $email): self {
      $this->email = $email;
      return $this;
   }

   /**
    * Get the value of email
    *
    * @return string
    */
   public function getEmail(): string {
      return $this->email;
   }

   /**
    * Get the value of password
    *
    * @return string
    */
   public function getPassword(): string {
      return $this->password;
   }

   /**
    * Set the value of password
    *
    * @param string $password
    *
    * @return self
    */
   public function setPassword(string $password): self {
      $this->password = $password;
      return $this;
   }

   public function findAll():array{
    // préparation try catch
    try{ 
        $request= $this->getBdd()->prepare("SELECT b.id_benevole, b.nom, b.email FROM benevole b");
    
        $request->execute();

        $tab = $request->fetchAll(PDO::FETCH_ASSOC); 
        return $tab; // retour les données récupérer depuis la bdd et les mettre dans un tableau

    } catch(EXCEPTION $error){die($error->getMessage());}

   }

   public function findByEmail():array | bool{
    try{ 
        $request= $this->getBdd()->prepare("SELECT b.id_benevole, b.nom, b.password FROM benevole b WHERE b.email =?");
    
        $request->bindParam(1,$this->email,PDO::PARAM_STR);

        $request->execute();

        $tab = $request->fetch(PDO::FETCH_ASSOC); // retour un seul email dans un tableau

        return $tab;

    }catch(EXCEPTION $error){die($error->getMessage());}


   }

   public function add():void{
    try{  
        $request = $this->getBdd()->prepare("INSERT INTO benevole (nom, email, password) VALUES (?, ?, ?)");

        $request->bindParam(1, $this->nom, PDO::PARAM_STR);
        $request->bindParam(2, $this->email, PDO::PARAM_STR);
        $request->bindParam(3, $this->password, PDO::PARAM_STR);
        $request->execute();

    }catch(EXCEPTION $error){die($error->getMessage());}

   }

  
}