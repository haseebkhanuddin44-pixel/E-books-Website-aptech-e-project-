#!/usr/bin/perl
use strict;
use warnings;
use DBI;
use Text::CSV;

# Database configuration
my $db_name = "global_publisher_db";
my $db_user = "root";
my $db_pass = "";
my $db_host = "localhost";

# Connect to database
my $dbh = DBI->connect("DBI:mysql:database=$db_name;host=$db_host", $db_user, $db_pass, { RaiseError => 1, AutoCommit => 1 }) 
    or die "Could not connect to database: $DBI::errstr";

# Prepare CSV file
my $csv = Text::CSV->new({ binary => 1, eol => $/ });
my $filename = "shipment_report_" . (1900 + (localtime)[5]) . sprintf("%02d%02d", (localtime)[4] + 1, (localtime)[3]) . ".csv";

open my $fh, ">:encoding(utf8)", $filename or die "Could not open $filename: $!";

# Write header
$csv->print($fh, ["Order ID", "User Name", "Book Title", "Type", "Weight", "Shipping Address", "Order Date"]);

# Fetch pending Hard Copy/CD shipments
my $sth = $dbh->prepare("
    SELECT o.id, u.name, b.title, b.type, b.weight, o.shipping_address, o.order_timestamp 
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN books b ON o.book_id = b.id
    WHERE o.status = 'Paid' AND b.type IN ('Hard Copy', 'CD')
");
$sth->execute();

while (my @row = $sth->fetchrow_array()) {
    $csv->print($fh, \@row);
}

close $fh;
$sth->finish();
$dbh->disconnect();

print "Daily shipment report generated: $filename\n";
