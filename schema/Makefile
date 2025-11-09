# This file is part of XBilling payments software.
# Copyright (C) 2019-2025 XBilling.  All rights reserved.
#
# THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
# The copyright notice above does not evidence any
# actual or intended publication of such source code.

DIR := $(abspath $(dir $(lastword $(MAKEFILE_LIST))))

.PHONY: master slave ch

master:
	mysql --defaults-file='$(DIR)/../.my.master.cnf'

slave:
	mysql --defaults-file='$(DIR)/../.my.slave.cnf'

ch:
	'$(DIR)/clickhouse-client'

# vim: ts=4 sw=4 noet
