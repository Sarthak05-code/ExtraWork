package main

import (
	"fmt"
	"strings"
)

// Caller represents a user whose identifying information
// can be displayed with a partially masked email address.
type Caller struct {
	UUID      int64
	user_name string
	email     string
}

// safe_print displays the caller's ID, username, and email address.
// It masks the email's local part with asterisks while preserving
// the original domain.
//
// Example:
//
//	sarthak@gmail.com -> *******@gmail.com
func safe_print(c *Caller) {
	// Separate the email's local part from its domain.
	email_parts := strings.Split(c.email, "@")

	// Determine how many characters need to be masked.
	user_name_len := len(email_parts[0])

	// Generate an equivalent number of masking characters.
	censored_email := strings.Repeat("*", user_name_len)

	// Reconstruct the email using the masked local part.
	safe_email := censored_email + "@" + email_parts[1]

	fmt.Printf(
		"ID: %v | Username: %v | Email: %v\n",
		c.UUID,
		c.user_name,
		safe_email,
	)
}

func main() {
	caller := Caller{
		101, "Sarthak", "sarthak@gmail.com",
	}

	caller_Second := Caller{
		102, "Sagar", "thapasagarkumar@gmail.com",
	}

	safe_print(&caller)
	safe_print(&caller_Second)
}
