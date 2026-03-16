#!/usr/bin/perl
use strict;
use warnings;
use DBI;
use POSIX qw(strftime);

# Database configuration
my $db_name = 'global_publisher_db';
my $db_user = 'root';
my $db_pass = '';
my $db_host = 'localhost';

# Backup directory (Absolute path for Windows)
my $backup_dir = 'C:/xampp/htdocs/New folder (3)/publisher_portal/backups';
unless (-d $backup_dir) {
    mkdir $backup_dir or die "Cannot create backup directory: $!";
}

# Timestamp for the filename
my $timestamp = strftime("%Y%m%d_%H%M%S", localtime);
my $backup_file = "backup_$timestamp.sql";
my $full_path = "$backup_dir/$backup_file";

print "Starting backup of $db_name to $full_path...\n";

# MySQL dump command (assuming mysqldump is in PATH)
my $dump_command = "mysqldump -h $db_host -u $db_user $db_name > \"$full_path\"";

# Execute backup
my $status = system($dump_command);

# Log the result to the database
my $dsn = "DBI:mysql:database=$db_name;host=$db_host";
my $dbh;
eval {
    $dbh = DBI->connect($dsn, $db_user, $db_pass, { RaiseError => 1, PrintError => 0 });
};

if ($@) {
    warn "Could not connect to database to log backup: $@\n";
} else {
    if ($status == 0) {
        my $sth = $dbh->prepare("INSERT INTO backup_log (status, file_name) VALUES (?, ?)");
        $sth->execute('Success', $backup_file);
        print "Backup successful: $backup_file\n";
    } else {
        my $sth = $dbh->prepare("INSERT INTO backup_log (status, file_name) VALUES (?, ?)");
        $sth->execute('Failed', undef);
        print "Backup failed with exit code: $status\n";
    }
    $dbh->disconnect();
}
