package main

import "fmt"

func main() {
	text := "Hello , world"

	for _, t := range text {
		if t % 2 == 0 {
			fmt.Printf("%c", t)
		}
	}

}
