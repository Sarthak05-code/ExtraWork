package main

import "fmt"


func FranticCaller(name string) (string, bool) {
	if len(name) > 10 {
		return "Proper Name" , true
	}
	return "Improper Name" , false
}

func main() {
	number := 10;
	fmt.Printf("The number is : %v\n" , number)

	ans , state := FranticCaller("Sarthak")

	if state {
		fmt.Printf("Your name is a %v", ans)
	} else {
		fmt.Printf("Your name is an %v" , ans)
	}
}