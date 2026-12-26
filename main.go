package main

import "fmt"

// fx = x * x - 1
func main() {
	n, i := 0, 0
	a, b, h, x, sum := 0.0, 0.0, 0.0, 0.0, 0.0

	fmt.Println("Enter lower and upper limit")
	_, err := fmt.Scanln(&a, &b)
	if err != nil {
		fmt.Println("Error : ", err)
		return
	}

	fmt.Printf("Enter number of interval : ")
	_, errr := fmt.Scanln(&n)
	if errr != nil {
		fmt.Println("Error : ", errr)
		return
	}

	h = (b - a) / float64(n)

	for i = 0; i <= n; i++ {
		x = a + float64(i)*h

		if i == 0 || i == n {
			sum += x * x
		} else {
			sum += 2 * x * x
		}
	}
	fmt.Printf("The answer is : %v", (h/2)*sum)

}
