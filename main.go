package main

import (
	"encoding/json"
	"fmt"
	"log"
	"os"
)

type UserData struct {
	Name       string   `json:"name"`
	Age        int      `json:"age"`
	Course     string   `json:"course"`
	Semester   string   `json:"semester"`
	Subject    []string `json:"subjects"`
	TotalMarks int      `json:"total_marks"`
}

func overflow() {

}

func main() {
	file, err := os.ReadFile("value.json")

	if err != nil {

		log.Fatal(err)
		return
	}

	var user UserData

	if err := json.Unmarshal(file, &user); err != nil {
		log.Fatal(err)
		return
	}

	fmt.Printf("Name : %v | Age : %v | Course : %v | Semester : %v \n", user.Name, user.Age, user.Course, user.Semester)
	fmt.Printf("Subjects : \n")
	for idx, val := range user.Subject {
		fmt.Printf("%d | %v \n", idx+1, val)
	}
	fmt.Printf("TotalMarks : %v", user.TotalMarks)
	fmt.Println()

}
