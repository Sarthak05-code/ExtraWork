package main

import "fmt"

func main() {
	text := "Hello , world"
	inventory := make([]rune , len(text))
	for _, t := range text {
		if t % 2 == 0 {
			fmt.Printf("%c", t)
			inventory = append(inventory, t)
		}
	}
	
	
}
