<?php


abstract class TeamMember {
    private ?int $id; 
    private string $username;
    private string $email;
    private string $password;
    private string $role;
    private int $team_id;

    public function __construct($id, $username, $email, $password, $role, $team_id, $createdAt){
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->teamId = $teamId;
        $this->password = $password;
        $this->role = $role;
    }

    abstract function canCreateProject();
    abstract function canAssignTasks();
    abstract function getRolePermissions();

    public function verifyPassword(string $password){

    }
    public function setPassword(){

    }
}

