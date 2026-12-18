package main

import (
	"errors"
	"fmt"
)

func countingSort(arr []int, exp int) {
	n := len(arr)

	output := make([]int, n)
	count := make([]int, 10)

	for i := 0; i < n; i++ {
		digit := (arr[i] / exp) % 10
		count[digit]++
	}

	for i := 1; i < 10; i++ {
		count[i] += count[i-1]
	}

	for i := n - 1; i >= 0; i-- {
		digit := (arr[i] / exp) % 10

		output[count[digit]-1] = arr[i]

		count[digit]--
	}

	for i := 0; i < n; i++ {
		arr[i] = output[i]
	}
}

func radixSort(arr []int) {
	max := arr[0]

	for i := 1; i < len(arr); i++ {
		if arr[i] > max {
			max = arr[i]
		}
	}

	for exp := 1; max/exp > 0; exp *= 10 {
		countingSort(arr, exp)
	}
}

// the way this function works is if the the user has 1 win and 1 loss, that is not a win
// if the user has 2 win and 1 loss, that one extra win is considered a win.
// so 50 win and 50 loss is 0% win rate, basically they cancel each other out until the extra is treated as a win or a loss.
func win_percentage(win float64, loss float64) (float64, error) {
	if win < 0 || loss < 0 {
		return 0, errors.New("wins and losses can't be negative")
	}

	total := win + loss
	if total == 0 {
		return 0, errors.New("total matches can't be zero.")
	}
	// abs since someone can send 20 & 21, without abs it would be -1. we dont need negative number here.
	return (abs(win-loss) / (total)) * 100, nil
}

// Here is the traditional win percentage system where matches won is divided by the total number of matches.
// so 2 win and 1 loss -> 66.67 eg : [the 66.67 being the 2 win and the remaining 33.33 being the loss, for a total of 3 matches]
func proper_win_percentage(win, loss float64) (float64, error) {
	if win < 0 || loss < 0 {
		return 0, errors.New("Win and losses can't be negative")
	}

	total := win + loss
	if total == 0 {
		return 0, errors.New("Total matches can't be zero.")
	}

	// abs since someone can send 20 & 21, without abs it would be -1. we dont need negative number here.
	return (win) / (total) * 100, nil
}

func abs(n float64) float64 {
	if n < 0 {
		return -n
	}
	return n
}

// reverse an array
func rev(arr []int) {
	// len will make index start/end from 1 , we need it to be at 0 
	// so we add - 1 to allow the one to be treated as 0.
	n := len(arr) - 1
	new_array := make([]int, 0, len(arr))
	for i := n; i >= 0; i-- {
		new_array = append(new_array, arr[i])
	}
	fmt.Println(new_array)
}
func new_new_line(text string) {
	fmt.Println(text + "\n\n")
}

func main() {

	numbers := []int{170, 45, 75, 90, 802, 24, 2, 66}
	radixSort(numbers)

	fmt.Println(numbers)

	match, err := win_percentage(2, 1)
	if err != nil {
		fmt.Println(err)
		return
	}
	wr, err := proper_win_percentage(29, 20)
	if err != nil {
		fmt.Println(err)
		return
	}
	fmt.Printf("The WinRate : %.2f\n", match)
	fmt.Printf("Your winrate is %.2f\n", wr)

	array_test := []int{1, 2, 3, 4, 5, 6}
	rev(array_test)
}
